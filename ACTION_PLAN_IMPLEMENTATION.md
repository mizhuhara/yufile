# YUFILE - ACTION PLAN: Implementasi Perbaikan

**Periode**: 4 Minggu  
**Developer Required**: 1 Full-Time  
**Total Effort**: 30 jam Week 1 + 26 jam Week 2 + Development Week 3-4  

---

## 🔴 MINGGU 1: CRITICAL FIXES

### TASK 1.1: Implementasi Signed URLs (4 Jam)

#### Langkah 1: Update ProcessController

**File**: `app/Http/Controllers/ProcessController.php`

Ubah method `download()`:

```php
// BEFORE:
public function download($id)
{
    $history = ProcessingHistory::where('user_id', auth()->id())
        ->where('status', 'success')
        ->findOrFail($id);

    if (empty($history->output_file_path) || !file_exists($history->output_file_path)) {
        abort(404, 'File not found or has expired.');
    }

    $filename = $history->output_file_name ?: basename($history->output_file_path);
    return response()->download($history->output_file_path, $filename);
}

// AFTER:
public function download($id)
{
    $history = ProcessingHistory::where('user_id', auth()->id())
        ->where('status', 'success')
        ->findOrFail($id);

    if (empty($history->output_file_path) || !file_exists($history->output_file_path)) {
        abort(404, 'File not found or has expired.');
    }

    // Cek expiry (harus download dalam 1 jam)
    if ($history->created_at->addHour()->isPast()) {
        abort(410, 'Download link has expired. Please reprocess the file.');
    }

    $filename = $history->output_file_name ?: basename($history->output_file_path);
    return response()->download($history->output_file_path, $filename);
}
```

#### Langkah 2: Update route ke signed URL

**File**: `routes/web.php`

```php
// BEFORE:
Route::get('/process/download/{id}', [ProcessController::class, 'download'])->name('process.download');

// AFTER:
Route::get('/process/download/{id}', [ProcessController::class, 'download'])
    ->middleware('signed')  // ✅ Add this
    ->name('process.download');
```

#### Langkah 3: Generate signed URL di response

**File**: `app/Http/Controllers/ProcessController.php`

Ubah method `process()` return value:

```php
// DALAM METHOD process() - saat return success:

// BEFORE:
return response()->json([
    'success'      => true,
    'download_url' => $result['download_url'],  // ❌ Public URL
    'output_name'  => $result['output_name'],
    'size'         => $result['size'] ?? 0,
    'message'      => $result['message'] ?? 'Processing complete!',
    'history_id'   => $history->id,
]);

// AFTER:
return response()->json([
    'success'      => true,
    'download_url' => URL::temporarySignedRoute(  // ✅ Signed URL
        'process.download',
        now()->addHour(),
        ['id' => $history->id]
    ),
    'output_name'  => $result['output_name'],
    'size'         => $result['size'] ?? 0,
    'message'      => $result['message'] ?? 'Processing complete!',
    'history_id'   => $history->id,
]);
```

#### Langkah 4: Test

```bash
# Run existing tests
php artisan test

# Manual test:
1. Upload file
2. Check response download_url (harus contain ?signature=xxx)
3. Click download → should work
4. Wait 1 hour
5. Try download again → should get 410 Gone
```

---

### TASK 1.2: Email Verification (8 Jam)

#### Langkah 1: Create Migration

```bash
php artisan make:migration add_email_verified_at_to_users_table
```

**File**: `database/migrations/YYYY_MM_DD_HHMMSS_add_email_verified_at_to_users_table.php`

```php
public function up(): void
{
    Schema::table('users', function (Blueprint $table) {
        $table->timestamp('email_verified_at')->nullable()->after('email');
    });
}

public function down(): void
{
    Schema::table('users', function (Blueprint $table) {
        $table->dropColumn('email_verified_at');
    });
}
```

#### Langkah 2: Jalankan Migration

```bash
php artisan migrate
```

#### Langkah 3: Update User Model

**File**: `app/Models/User.php`

```php
// Tambah method:
public function markEmailAsVerified(): bool
{
    return $this->forceFill([
        'email_verified_at' => $this->freshTimestamp(),
    ])->save();
}

public function hasVerifiedEmail(): bool
{
    return null !== $this->email_verified_at;
}

public function sendEmailVerificationNotification(): void
{
    // Implementasi di notification
}
```

#### Langkah 4: Create Notification

```bash
php artisan make:notification VerifyEmailNotification
```

**File**: `app/Notifications/VerifyEmailNotification.php`

```php
<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Support\Facades\URL;

class VerifyEmailNotification extends VerifyEmail
{
    public function toMail($notifiable)
    {
        $verificationUrl = $this->verificationUrl($notifiable);

        return $this->buildMailMessage($verificationUrl);
    }

    protected function verificationUrl($notifiable)
    {
        return URL::temporarySignedRoute(
            'verification.verify',
            now()->addHours(24),
            [
                'id' => $notifiable->getKey(),
                'hash' => sha1($notifiable->getEmailForVerification()),
            ]
        );
    }

    protected function buildMailMessage($url)
    {
        return (new \Illuminate\Mail\Mailable)
            ->subject('Verifikasi Email YUFILE')
            ->view('emails.verify-email')
            ->with(['url' => $url]);
    }
}
```

#### Langkah 5: Create Routes

**File**: `routes/web.php`

```php
// Tambah sebelum auth routes:
Route::middleware('auth')->group(function () {
    Route::get('/email/verify', function () {
        return view('auth.verify-email');
    })->name('verification.notice');

    Route::post('/email/verification-notification', function () {
        auth()->user()->sendEmailVerificationNotification();
        return back()->with('message', 'Verification link sent!');
    })->middleware('throttle:6,1')->name('verification.send');

    Route::get('/email/verify/{id}/{hash}', function (Request $request, $id, $hash) {
        $user = User::findOrFail($id);
        
        if (sha1($user->email) !== $hash) {
            abort(403);
        }

        if ($user->hasVerifiedEmail()) {
            return redirect('/dashboard');
        }

        $user->markEmailAsVerified();
        
        return redirect('/dashboard')->with('message', 'Email verified!');
    })->name('verification.verify');
});
```

#### Langkah 6: Update RegisterController

**File**: `app/Http/Controllers/Auth/AuthController.php`

```php
public function register(RegisterRequest $request)
{
    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
    ]);

    // ✅ Send verification email
    $user->sendEmailVerificationNotification();

    return redirect('/email/verify')->with(
        'message',
        'Registration successful! Please verify your email.'
    );
}
```

#### Langkah 7: Create Middleware

```bash
php artisan make:middleware EnsureEmailIsVerified
```

**File**: `app/Http/Middleware/EnsureEmailIsVerified.php`

```php
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureEmailIsVerified
{
    public function handle(Request $request, Closure $next)
    {
        if (
            !$request->user() ||
            $request->user()->hasVerifiedEmail()
        ) {
            return $next($request);
        }

        return redirect('/email/verify')->with(
            'message',
            'Please verify your email before accessing tools.'
        );
    }
}
```

#### Langkah 8: Apply Middleware ke Tool Routes

**File**: `routes/web.php`

```php
// Protect tool processing route:
Route::post('/process/{category}/{tool}', [ProcessController::class, 'process'])
    ->middleware('verified')  // ✅ Add this
    ->name('process.tool');
```

#### Langkah 9: Create Email View

**File**: `resources/views/emails/verify-email.blade.php`

```blade
<!DOCTYPE html>
<html>
<body>
    <h1>Verifikasi Email YUFILE</h1>
    
    <p>Halo {{ $user->name ?? 'User' }},</p>
    
    <p>Terima kasih sudah mendaftar di YUFILE!</p>
    
    <p>
        <a href="{{ $url }}" 
           style="background: #3b82f6; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;">
            Verifikasi Email Saya
        </a>
    </p>
    
    <p>Link ini berlaku selama 24 jam.</p>
    
    <p>Jika tidak melakukan registrasi, abaikan email ini.</p>
</body>
</html>
```

#### Langkah 10: Test

```bash
# Run tests
php artisan test

# Manual test:
1. Register new user
2. Check email (verify link)
3. Click link
4. Should be redirected to dashboard verified
5. Try process file → should work
6. Logout, login, try without verify → should redirect to verify page
```

---

### TASK 1.3: Rate Limiting Auth (2 Jam)

**File**: `app/Http/Controllers/Auth/AuthController.php`

```php
use Illuminate\Support\Facades\RateLimiter;

public function login(LoginRequest $request)
{
    // Rate limiting: max 5 attempts per minute
    if (
        RateLimiter::tooManyAttempts(
            'login_attempts:' . $request->ip(),
            5
        )
    ) {
        return response()->json([
            'error' => 'Too many login attempts. Try again in ' . 
                       RateLimiter::availableIn('login_attempts:' . $request->ip()) . 
                       ' seconds.'
        ], 429);
    }

    if (!Auth::attempt($request->only('email', 'password'))) {
        RateLimiter::hit('login_attempts:' . $request->ip());
        
        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    // Clear rate limiting on success
    RateLimiter::clear('login_attempts:' . $request->ip());

    return redirect()->intended('/dashboard');
}

public function register(RegisterRequest $request)
{
    // Rate limiting: max 3 registrations per hour per IP
    if (
        RateLimiter::tooManyAttempts(
            'register:' . $request->ip(),
            3,
            60
        )
    ) {
        return back()->withErrors([
            'email' => 'Too many registration attempts. Try again later.'
        ]);
    }

    // ... rest of registration code ...
    
    RateLimiter::hit('register:' . $request->ip());
}
```

---

### TASK 1.4: Database Indexes (4 Jam)

**File**: `database/migrations/YYYY_MM_DD_HHMMSS_add_indexes_to_tables.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Most critical index
        Schema::table('processing_history', function (Blueprint $table) {
            $table->index(['user_id', 'created_at']);
            $table->index('tool_category');
            $table->index('status');
        });

        Schema::table('user_files', function (Blueprint $table) {
            $table->index('user_id');
            $table->index('created_at');
        });

        Schema::table('subscriptions', function (Blueprint $table) {
            $table->index('user_id');
        });

        Schema::table('favorites', function (Blueprint $table) {
            $table->index(['user_id', 'tool_id']);
        });
    }

    public function down(): void
    {
        Schema::table('processing_history', function (Blueprint $table) {
            $table->dropIndex(['user_id', 'created_at']);
            $table->dropIndex('tool_category');
            $table->dropIndex('status');
        });

        Schema::table('user_files', function (Blueprint $table) {
            $table->dropIndex('user_id');
            $table->dropIndex('created_at');
        });

        Schema::table('subscriptions', function (Blueprint $table) {
            $table->dropIndex('user_id');
        });

        Schema::table('favorites', function (Blueprint $table) {
            $table->dropIndex(['user_id', 'tool_id']);
        });
    }
};
```

Jalankan:
```bash
php artisan migrate
```

---

## ✅ VERIFICATION CHECKLIST MINGGU 1

- [ ] Signed URLs working (click link after 1 hour shows 410)
- [ ] Email verification sent on register
- [ ] Unverified users cannot access tools
- [ ] Login rate limiting working (5x per minute)
- [ ] Register rate limiting working (3x per hour)
- [ ] Database indexes created
- [ ] All tests passing (51/51)
- [ ] No regression di existing features

---

## 🟡 MINGGU 2: SCALE PREPARATION

### TASK 2.1: Queue Jobs Implementation (16 Jam)

#### Langkah 1: Create Job Classes

```bash
php artisan make:job ProcessPdfJob
php artisan make:job ProcessImageJob
php artisan make:job ProcessOfficeJob
php artisan make:job ProcessArchiveJob
```

#### Langkah 2: Implement ProcessPdfJob

**File**: `app/Jobs/ProcessPdfJob.php`

```php
<?php

namespace App\Jobs;

use App\Models\ProcessingHistory;
use App\Services\PdfService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class ProcessPdfJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $timeout = 300; // 5 menit
    public $tries = 3;

    public function __construct(
        public int $historyId,
        public string $tool,
        public array $inputPaths,
        public array $parameters = []
    ) {}

    public function handle(PdfService $pdfService): void
    {
        $history = ProcessingHistory::find($this->historyId);
        
        if (!$history) {
            return;
        }

        try {
            // Update status ke processing
            $history->update(['status' => 'processing']);

            $tempDir = storage_path('app/temp/' . uniqid('pdf_'));
            mkdir($tempDir, 0755, true);

            $result = match ($this->tool) {
                'merge-pdf' => $this->handleMerge($pdfService, $inputPaths, $tempDir),
                'split-pdf' => $this->handleSplit($pdfService, $inputPaths[0], $tempDir),
                'compress-pdf' => $this->handleCompress($pdfService, $inputPaths[0], $tempDir),
                // ... handle lainnya
                default => throw new \InvalidArgumentException("Unknown PDF tool: {$this->tool}")
            };

            // Verify output
            if (!file_exists($result['output'])) {
                throw new \RuntimeException('Output file not created');
            }

            // Update history dengan hasil
            $history->update([
                'status' => 'success',
                'output_file_name' => $result['output_name'],
                'output_file_path' => $result['output'],
                'output_file_size' => filesize($result['output']),
            ]);

            // Cleanup temp
            array_map('unlink', glob($tempDir . '/*'));
            rmdir($tempDir);

            Log::info('PDF job completed', ['history_id' => $this->historyId]);

        } catch (\Throwable $e) {
            Log::error('PDF job failed', [
                'history_id' => $this->historyId,
                'tool' => $this->tool,
                'error' => $e->getMessage(),
            ]);

            $history->update([
                'status' => 'failed',
                'error_message' => $e->getMessage(),
            ]);

            throw $e; // Re-throw untuk queue retry
        }
    }

    private function handleMerge($service, $paths, $tempDir): array
    {
        $outputName = 'merged_' . uniqid() . '.pdf';
        $outputPath = storage_path("app/public/{$outputName}");
        $service->merge($paths, $outputPath);
        return [
            'output' => $outputPath,
            'output_name' => $outputName,
        ];
    }

    // ... handle methods lainnya
}
```

#### Langkah 3: Update ProcessController untuk Dispatch Jobs

**File**: `app/Http/Controllers/ProcessController.php`

```php
// Dalam method process(), ubah:

try {
    // Create history record dengan status 'queued'
    $history = ProcessingHistory::create([
        'user_id'          => $user?->id,
        'tool_name'        => $tool,
        'tool_category'    => $category,
        'input_file_name'  => $inputFiles[0]->getClientOriginalName(),
        'input_file_size'  => $inputFiles[0]->getSize(),
        'status'           => 'queued',  // ✅ Queued, not processing yet
        'ip_address'       => $request->ip(),
    ]);

    // Store input files
    $inputPaths = [];
    foreach ($inputFiles as $file) {
        $inputPaths[] = $this->storeTemp($file);
    }

    // Dispatch job based on category
    $job = match ($category) {
        'pdf'     => ProcessPdfJob::dispatch($history->id, $tool, $inputPaths, $request->all()),
        'image'   => ProcessImageJob::dispatch($history->id, $tool, $inputPaths, $request->all()),
        'office'  => ProcessOfficeJob::dispatch($history->id, $tool, $inputPaths, $request->all()),
        'archive' => ProcessArchiveJob::dispatch($history->id, $tool, $inputPaths, $request->all()),
    };

    // Return immediately dengan job info
    return response()->json([
        'success'    => true,
        'status'     => 'queued',
        'history_id' => $history->id,
        'message'    => 'Your file is being processed. Check back shortly.',
    ], 202); // HTTP 202 Accepted

} catch (\Throwable $e) {
    // ... error handling
}
```

#### Langkah 4: Create Status Check Endpoint

```php
// Dalam ProcessController:
public function status($id)
{
    $history = ProcessingHistory::where('user_id', auth()->id())
        ->findOrFail($id);

    return response()->json([
        'id' => $history->id,
        'status' => $history->status,  // queued / processing / success / failed
        'output_name' => $history->output_file_name,
        'download_url' => $history->status === 'success'
            ? URL::temporarySignedRoute('process.download', now()->addHour(), ['id' => $history->id])
            : null,
        'error' => $history->error_message,
    ]);
}

// Route:
Route::get('/process/status/{id}', [ProcessController::class, 'status'])
    ->middleware('auth')
    ->name('process.status');
```

#### Langkah 5: Setup Queue Configuration

**File**: `.env`

```env
# Database queue (default)
QUEUE_CONNECTION=database

# Atau gunakan Redis untuk better performance:
QUEUE_CONNECTION=redis
REDIS_HOST=127.0.0.1
REDIS_PORT=6379
```

#### Langkah 6: Create Queue Migration (if using database queue)

```bash
php artisan queue:table
php artisan migrate
```

#### Langkah 7: Start Queue Worker

```bash
# Development:
php artisan queue:work

# Production (dengan Supervisor):
# Create /etc/supervisor/conf.d/yufile-queue.conf (see Infrastructure Guide)
```

#### Langkah 8: Update Frontend untuk Poll Status

**In tool views** (JavaScript with Alpine.js):

```javascript
async function processFile(category, tool, formData) {
    const response = await fetch(`/process/${category}/${tool}`, {
        method: 'POST',
        body: formData
    });

    const result = await response.json();
    
    if (result.status === 'queued') {
        // Poll status setiap 2 detik
        checkStatus(result.history_id);
    }
}

async function checkStatus(historyId) {
    const response = await fetch(`/process/status/${historyId}`);
    const result = await response.json();

    if (result.status === 'success') {
        // Show download button
        window.location.href = result.download_url;
    } else if (result.status === 'processing') {
        // Show "Processing..." message
        setTimeout(() => checkStatus(historyId), 2000);
    } else if (result.status === 'failed') {
        // Show error message
        alert('Processing failed: ' + result.error);
    }
}
```

---

### TASK 2.2: File Cleanup Job (2 Jam)

```bash
php artisan make:command CleanupOldFiles
```

**File**: `app/Console/Commands/CleanupOldFiles.php`

```php
<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Symfony\Component\Finder\Finder;

class CleanupOldFiles extends Command
{
    protected $signature = 'cleanup:old-files';
    protected $description = 'Delete temp files older than 24 hours and processed files older than 7 days';

    public function handle()
    {
        // Cleanup temp files (24 jam)
        $tempDir = storage_path('app/temp');
        $this->cleanDirectory($tempDir, 86400); // 24 jam dalam detik
        
        // Cleanup processed files (7 hari)
        $publicDir = storage_path('app/public');
        $this->cleanDirectory($publicDir, 604800); // 7 hari dalam detik

        $this->info('Old files cleaned up successfully');
    }

    private function cleanDirectory($directory, $age)
    {
        if (!is_dir($directory)) {
            return;
        }

        $finder = new Finder();
        $finder->files()->in($directory)->date("< now - {$age} seconds");

        foreach ($finder as $file) {
            unlink($file->getRealPath());
            $this->line("Deleted: {$file->getFilename()}");
        }
    }
}
```

#### Register di Scheduler

**File**: `app/Console/Kernel.php`

```php
protected function schedule(Schedule $schedule)
{
    $schedule->command('cleanup:old-files')
        ->daily()
        ->at('02:00'); // Jam 2 pagi setiap hari
}
```

#### Test:
```bash
# Manual run:
php artisan cleanup:old-files

# Verify with:
ls -la storage/app/temp/
ls -la storage/app/public/
```

---

### TASK 2.3: Sentry Integration (4 Jam)

```bash
composer require sentry/sentry-laravel
php artisan vendor:publish --provider="Sentry\Laravel\ServiceProvider"
```

**File**: `.env`

```env
SENTRY_LARAVEL_DSN=https://your-key@sentry.io/your-project-id
SENTRY_ENVIRONMENT=production
SENTRY_TRACES_SAMPLE_RATE=0.1
```

**File**: `config/sentry.php` (auto-generated, tinggal configure)

```php
'before_send' => function (\Sentry\Event $event, ?\Sentry\EventHint $hint) {
    // Filter sensitive data
    if ($hint && $hint->exception) {
        // Don't send password reset tokens
        if (strpos($hint->exception->getMessage(), 'token') !== false) {
            return null;
        }
    }
    return $event;
},
```

#### Test:
```bash
php artisan tinker
>>> throw new \Exception("Test error");
# Should appear in Sentry dashboard
```

---

### TASK 2.4: Monitoring Alerts (4 Jam)

Create custom monitoring dengan Laravel Pulse atau New Relic:

```bash
composer require laravel/pulse
php artisan pulse:install
```

Or setup alerts dalam config:

**File**: `app/Http/Middleware/MonitoringMiddleware.php`

```php
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Log;

class MonitoringMiddleware
{
    public function handle($request, Closure $next)
    {
        $start = microtime(true);

        $response = $next($request);

        $duration = microtime(true) - $start;

        // Log slow requests
        if ($duration > 1) {
            Log::warning('Slow request', [
                'path' => $request->path(),
                'duration' => $duration,
                'method' => $request->method(),
            ]);
        }

        // Monitor disk space
        $diskFree = disk_free_space('/');
        $diskTotal = disk_total_space('/');
        $percentUsed = 100 - ($diskFree / $diskTotal * 100);

        if ($percentUsed > 80) {
            Log::alert('Disk space critical', ['percent_used' => $percentUsed]);
        }

        return $response;
    }
}
```

---

## ✅ VERIFICATION CHECKLIST MINGGU 2

- [ ] Queue jobs implemented dan working
- [ ] File cleanup scheduled
- [ ] Sentry integration active
- [ ] Monitor dapat detect alerts
- [ ] Load test passed (50 concurrent)
- [ ] All tests passing
- [ ] Job retries working (3 attempts)
- [ ] WebSocket/polling status updates working

---

## 📝 NEXT STEPS

**Minggu 3-4 Continue dengan**:
1. API endpoints implementation
2. Analytics dashboard
3. Security audit
4. Performance testing
5. Public launch preparation


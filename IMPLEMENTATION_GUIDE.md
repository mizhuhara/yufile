# YUFILE Implementation & Developer Guide

## Quick Start for New Developers

### 1. Initial Setup

```bash
# Clone repository
git clone <repo-url>
cd YUFILE

# Install dependencies
composer install
npm install

# Setup environment
cp .env.example .env
php artisan key:generate

# Database setup
php artisan migrate
php artisan db:seed

# Start development server
composer run dev
```

**Access Points**:
- Main app: http://yufile.test
- Admin panel: http://yufile.test/admin (login with admin user)
- Tools: http://yufile.test/tools

---

## Project Structure Overview

### Directory Reference

```
app/
├─ Console/              Command scripts
├─ Events/              Application events
├─ Exceptions/          Custom exceptions
├─ Http/
│  ├─ Controllers/      Route handlers
│  │  ├─ Auth/          Authentication
│  │  ├─ Web/           Public pages
│  │  ├─ Admin/         Admin CRUD
│  │  └─ ProcessController.php (CORE - 561 lines)
│  ├─ Middleware/       Route middleware
│  └─ Requests/         Form validation classes
├─ Jobs/                Queue jobs (currently empty)
├─ Mail/                Email classes
├─ Models/              Eloquent models (11 total)
├─ Notifications/       Notification classes
├─ Providers/           Service providers
└─ Services/            Business logic (4 services)

database/
├─ migrations/          Schema definitions (16 files)
├─ seeders/             Test data generators
└─ factories/           Model factories

resources/
├─ css/                 Tailwind CSS
├─ js/                  Alpine.js code
└─ views/
   ├─ layouts/          Master templates
   ├─ components/       Reusable Blade components
   ├─ partials/         Header, footer, nav
   ├─ auth/             Login, register pages
   ├─ pages/            Static pages
   ├─ tools/            26 tool interfaces
   ├─ user/             Dashboard, profile, history
   └─ admin/            Admin panel pages

routes/
├─ web.php              All HTTP routes (129 total)
└─ console.php          CLI commands

storage/
├─ app/
│  ├─ private/          Uploaded files (not web-accessible)
│  └─ public/           Processed output (web-accessible)
├─ logs/                Application logs
└─ framework/           Cache, sessions, views

tests/
├─ Unit/                Service logic tests
├─ Feature/             User flow tests
└─ CreatesApplication.php   Base test class

config/                 Configuration files
public/                 Web root
bootstrap/              Framework bootstrap
```

---

## Adding a New File Processing Tool

### Step 1: Create Service Method

**File**: `app/Services/{Category}Service.php`

Example - Add image blur to ImageService:

```php
public function blur(string $inputPath, string $outputPath, int $radius = 5): string
{
    $image = Image::read($inputPath);
    $image->blur($radius);
    $image->save($outputPath);
    return $outputPath;
}
```

### Step 2: Add Handler in ProcessController

**File**: `app/Http/Controllers/ProcessController.php`

Add to `processImage()` match statement:

```php
'blur-image' => $this->handleImageBlur($inputFiles, $tempDir, $request),
```

Add handler method:

```php
private function handleImageBlur(array $inputFiles, string $tempDir, Request $request): array
{
    $radius = (int) $request->input('radius', 5);
    $file = $inputFiles[0];
    $ext = strtolower($file->getClientOriginalExtension());
    $outputName = 'blurred_' . uniqid() . '.' . $ext;
    $outputPath = storage_path("app/public/{$outputName}");
    $this->imageService->blur($file->path(), $outputPath, $radius);
    return $this->result($outputName, $outputPath);
}
```

### Step 3: Add Route

**File**: `routes/web.php`

Add to tool routes:

```php
Route::get('/blur-image', [ToolController::class, 'blurImage'])->name('tools.image.blur');
```

### Step 4: Add Controller Method

**File**: `app/Http/Controllers/Web/ToolController.php`

```php
public function blurImage()
{
    return view('tools.image.blur');
}
```

### Step 5: Create Blade Template

**File**: `resources/views/tools/image/blur.blade.php`

```blade
<x-tool-layout title="Blur Image" category="image" tool="blur-image">
    <form @submit.prevent="processFiles('image', 'blur-image')" class="space-y-4">
        <div class="form-group">
            <label class="block mb-2">Blur Radius (1-50)</label>
            <input type="range" name="radius" min="1" max="50" value="5" class="w-full">
        </div>
        
        <!-- Upload area component -->
        <div class="upload-area"></div>
        
        <button type="submit" class="btn btn-primary w-full">Blur Image</button>
    </form>
</x-tool-layout>
```

### Step 6: Add Test

**File**: `tests/Feature/ImageProcessingTest.php`

```php
public function test_blur_image_works()
{
    $response = $this->post('/process/image/blur-image', [
        'files' => UploadedFile::fake()->image('test.jpg'),
        'radius' => 10,
    ]);
    
    $response->assertStatus(200);
    $response->assertJsonStructure(['success', 'download_url']);
}
```

### Step 7: Register Tool in Database (Optional)

**File**: `database/seeders/ToolSeeder.php`

```php
Tool::create([
    'category_id' => Category::where('slug', 'image')->first()->id,
    'name' => 'Blur Image',
    'slug' => 'blur-image',
    'description' => 'Apply blur effect to images',
]);
```

---

## Creating a New Admin Feature

### Example: Add Tool Usage Statistics

#### Step 1: Add Route

**File**: `routes/web.php`

```php
Route::get('admin/stats', [AdminController::class, 'stats'])->name('admin.stats');
```

#### Step 2: Add Controller Method

**File**: `app/Http/Controllers/Admin/AdminController.php`

```php
public function stats()
{
    $toolStats = ProcessingHistory::select('tool_name', DB::raw('count(*) as total'))
        ->groupBy('tool_name')
        ->orderByDesc('total')
        ->limit(10)
        ->get();
    
    return view('admin.stats.index', compact('toolStats'));
}
```

#### Step 3: Create View

**File**: `resources/views/admin/stats/index.blade.php`

```blade
@extends('admin.layouts.admin')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-6">Tool Usage Statistics</h1>
    
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Tool Name</th>
                <th>Usage Count</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($toolStats as $stat)
            <tr>
                <td>{{ $stat->tool_name }}</td>
                <td>{{ $stat->total }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
```

---

## Database Migrations Guide

### Creating a New Migration

```bash
php artisan make:migration create_invoices_table
```

### Migration Structure

**File**: `database/migrations/YYYY_MM_DD_HHMMSS_create_invoices_table.php`

```php
public function up(): void
{
    Schema::create('invoices', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->string('invoice_number')->unique();
        $table->decimal('amount', 10, 2);
        $table->enum('status', ['pending', 'paid', 'cancelled'])->default('pending');
        $table->timestamp('paid_at')->nullable();
        $table->timestamps();
        $table->softDeletes();
        
        // Indexes
        $table->index('user_id');
        $table->index('created_at');
    });
}

public function down(): void
{
    Schema::dropIfExists('invoices');
}
```

### Running Migrations

```bash
# Run all pending migrations
php artisan migrate

# Run specific migration
php artisan migrate --path=database/migrations/2024_01_01_create_invoices_table.php

# Rollback last batch
php artisan migrate:rollback

# Reset all migrations
php artisan migrate:reset

# Refresh (reset + run)
php artisan migrate:refresh
```

---

## Testing Guide

### Running Tests

```bash
# Run all tests
composer test
php artisan test

# Run specific test file
php artisan test tests/Feature/AuthenticationTest.php

# Run with coverage
php artisan test --coverage

# Run single test method
php artisan test tests/Feature/AuthenticationTest.php --filter=test_user_can_login
```

### Writing a Feature Test

**File**: `tests/Feature/MyFeatureTest.php`

```php
<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;

class MyFeatureTest extends TestCase
{
    public function test_authenticated_user_can_access_dashboard()
    {
        $user = User::factory()->create();
        
        $response = $this->actingAs($user)->get('/dashboard');
        
        $response->assertStatus(200);
        $response->assertSee('Dashboard');
    }
    
    public function test_guest_cannot_access_dashboard()
    {
        $response = $this->get('/dashboard');
        
        $response->assertRedirect('/login');
    }
    
    public function test_admin_can_view_users()
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create();
        
        $response = $this->actingAs($admin)->get('/admin/users');
        
        $response->assertStatus(200);
        $response->assertSee($user->email);
    }
}
```

### Writing a Unit Test

**File**: `tests/Unit/PdfServiceTest.php`

```php
<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Services\PdfService;

class PdfServiceTest extends TestCase
{
    private PdfService $pdfService;
    
    protected function setUp(): void
    {
        parent::setUp();
        $this->pdfService = new PdfService();
    }
    
    public function test_pdf_merge_creates_output_file()
    {
        $input1 = storage_path('fixtures/sample1.pdf');
        $input2 = storage_path('fixtures/sample2.pdf');
        $output = storage_path('app/temp/merged_test.pdf');
        
        $this->pdfService->merge([$input1, $input2], $output);
        
        $this->assertFileExists($output);
        unlink($output);
    }
}
```


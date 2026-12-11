# YUFILE Troubleshooting & API Reference

## Common Issues & Solutions

### Issue 1: File Download Not Working

**Symptoms**: Click download, get 404 or blank page

**Root Causes**:
- `APP_URL` in `.env` doesn't match actual domain
- Output file not created in `storage/app/public/`
- File permissions on storage directory

**Solutions**:

```bash
# 1. Check APP_URL matches your domain
cat .env | grep APP_URL
# Should be: APP_URL=http://yufile.test (or your actual domain)

# 2. Verify storage directory exists and is writable
mkdir -p storage/app/public
chmod -R 775 storage/app/public
chmod -R 775 storage/app/private

# 3. Link storage to public (for URL access)
php artisan storage:link

# 4. Clear config cache
php artisan config:clear
php artisan cache:clear

# 5. Check ProcessingHistory table for errors
php artisan tinker
>>> ProcessingHistory::latest()->first();
```

### Issue 2: Rate Limiting Not Working

**Symptoms**: Users can bypass 20-request limit

**Check**:
```php
// In ProcessController::process()
$todayCount = ProcessingHistory::where('user_id', $user->id)
    ->whereDate('created_at', today())
    ->count();

if ($todayCount >= $dailyLimit) {
    // Should return 429
}
```

**Debug**:
```bash
php artisan tinker
>>> ProcessingHistory::where('user_id', 1)->whereDate('created_at', today())->count()
# Compare with subscription limit
>>> User::find(1)->getOrCreateSubscription()->daily_processing_limit
```

### Issue 3: PDF Processing Fails

**Symptoms**: PDF operations return "Processing failed" error

**Check Logs**:
```bash
tail -f storage/logs/laravel.log

# Look for: "YUFILE Processing Error"
```

**Common PDF Issues**:
- Input PDF is corrupted: Use test file first
- Insufficient disk space: `df -h`
- TCPDF permissions: Check `storage/app/temp/` directory

**Test PDF Processing**:
```bash
php artisan tinker
>>> $service = new App\Services\PdfService();
>>> $result = $service->merge(['/path/to/1.pdf', '/path/to/2.pdf'], '/tmp/test.pdf');
>>> file_exists($result);
```

### Issue 4: Admin Panel Inaccessible

**Symptoms**: Get 403 Forbidden when accessing `/admin`

**Cause**: User doesn't have `is_admin = 1` flag

**Fix**:
```bash
php artisan tinker
>>> $user = User::find(1);
>>> $user->update(['is_admin' => true]);
>>> $user->is_admin;
```

### Issue 5: Tests Failing

**Symptoms**: `composer test` shows failures

**Debug**:
```bash
# Run with verbose output
php artisan test --verbose

# Run single test
php artisan test tests/Feature/AuthenticationTest.php --filter=test_user_can_login

# Check test database
php artisan test --env=testing
```

**Common Test Issues**:
- Database migration failed: `php artisan migrate:fresh --env=testing`
- Missing test files: Verify `tests/` directory structure
- Incorrect assertions: Check expected vs actual values

---

## Performance Tuning

### Database Optimization

```bash
# Add indexes to frequently queried columns
php artisan tinker

>>> DB::statement('
    ALTER TABLE processing_history
    ADD INDEX idx_user_date (user_id, created_at)
');

>>> DB::statement('
    ALTER TABLE processing_history
    ADD INDEX idx_tool_category (tool_category)
');
```

### Caching Strategy

```php
// Cache tool catalog (rarely changes)
// In ToolController
$tools = Cache::remember('tools_list', 3600, function () {
    return Tool::with('category')->get();
});

// Cache user subscription
$subscription = Cache::remember("user_{$user->id}_subscription", 60, function () use ($user) {
    return $user->getOrCreateSubscription();
});
```

### Query Optimization

**Bad** (N+1 problem):
```php
$histories = ProcessingHistory::all();
foreach ($histories as $history) {
    echo $history->user->email; // Query in loop!
}
```

**Good** (Eager loading):
```php
$histories = ProcessingHistory::with('user')->get();
foreach ($histories as $history) {
    echo $history->user->email; // No extra query
}
```

---

## API Reference

### File Processing Endpoint

```
POST /process/{category}/{tool}
```

**Parameters**:
| Name | Type | Required | Description |
|------|------|----------|-------------|
| files | file[] | Yes | One or more files to process |
| [tool-specific] | varies | No | Additional parameters (quality, dimensions, etc.) |

**Categories & Tools**:

**PDF** (11 tools):
```
merge-pdf, split-pdf, compress-pdf, rotate-pdf, unlock-pdf,
protect-pdf, watermark-pdf, remove-pages, extract-pages,
page-number, organize-pdf
```

**Image** (9 tools):
```
compress-image, resize-image, crop-image, rotate-image,
convert-jpg-png, convert-png-jpg, convert-webp-jpg,
convert-jpg-webp, convert-png-webp
```

**Office** (4 tools):
```
word-to-pdf, excel-to-pdf, powerpoint-to-pdf, pdf-to-image
```

**Archive** (2 tools):
```
zip-creator, zip-extractor
```

**Example Requests**:

```bash
# PDF Merge
curl -X POST http://yufile.test/process/pdf/merge-pdf \
  -F "files=@doc1.pdf" \
  -F "files=@doc2.pdf"

# Image Resize
curl -X POST http://yufile.test/process/image/resize-image \
  -F "files=@photo.jpg" \
  -F "width=800" \
  -F "height=600" \
  -F "maintain_aspect_ratio=true"

# PDF Compress
curl -X POST http://yufile.test/process/pdf/compress-pdf \
  -F "files=@large.pdf" \
  -F "quality=60"
```

**Response (200 OK)**:
```json
{
  "success": true,
  "download_url": "/storage/merged_abc123.pdf",
  "output_name": "merged_abc123.pdf",
  "size": 2048576,
  "message": "Processing complete! Your file is ready for download.",
  "history_id": 42
}
```

**Response (413 Payload Too Large)**:
```json
{
  "error": "File large.pdf exceeds the 50MB size limit."
}
```

**Response (429 Too Many Requests)**:
```json
{
  "error": "Daily processing limit reached. Upgrade to Pro for unlimited processing."
}
```

---

### Tool-Specific Parameters

#### PDF Tools

**compress-pdf**:
- `quality` (int, 1-100, default: 60) - Compression level

**rotate-pdf**:
- `degrees` (int, default: 90) - Rotation angle

**unlock-pdf**:
- `password` (string, optional) - Password for locked PDF

**protect-pdf**:
- `password` (string, default: '') - Password to set

**watermark-pdf**:
- `watermark_text` (string, default: 'YUFILE') - Watermark text

**remove-pages**:
- `pages` (string, comma-separated) - Pages to remove (e.g., "1,3,5")

**extract-pages**:
- `pages` (string, comma-separated) - Pages to extract

**organize-pdf**:
- `page_order` (string, comma-separated) - New page order (e.g., "3,1,2")

#### Image Tools

**compress-image**:
- `quality` (int, 1-100, default: 60) - Quality level

**resize-image**:
- `width` (int, default: 800) - Target width
- `height` (int, default: 600) - Target height
- `maintain_aspect_ratio` (bool, default: true) - Keep proportions

**crop-image**:
- `x` (int, default: 0) - Starting X coordinate
- `y` (int, default: 0) - Starting Y coordinate
- `width` (int, default: 400) - Crop width
- `height` (int, default: 400) - Crop height

**rotate-image**:
- `degrees` (float, default: 90) - Rotation angle

---

### Authentication Endpoints

```
POST /login
Content-Type: application/x-www-form-urlencoded

email=user@example.com&password=secret&remember=true
```

**Response (302 Redirect)**:
Redirects to `/dashboard` on success

**Response (422 Unprocessable Entity)**:
```json
{
  "message": "The given data was invalid.",
  "errors": {
    "email": ["The email field is required."],
    "password": ["The password must be at least 6 characters."]
  }
}
```

---

```
POST /register
Content-Type: application/x-www-form-urlencoded

name=John&email=john@example.com&password=secret&password_confirmation=secret
```

**Validation Rules**:
- name: required, string, max:255
- email: required, email, unique:users
- password: required, min:6, confirmed

---

```
GET /forgot-password
POST /forgot-password
Content-Type: application/x-www-form-urlencoded

email=user@example.com
```

Sends password reset email with token link.

---

### History API

```
GET /history?category=pdf&page=1
Authorization: Bearer {session_token}
```

**Query Parameters**:
- `category` (string, optional) - Filter by category (pdf, image, office, archive, all)
- `page` (int, optional) - Pagination page number

**Response (200 OK)**:
```json
{
  "current_page": 1,
  "data": [
    {
      "id": 42,
      "user_id": 1,
      "tool_name": "merge-pdf",
      "tool_category": "pdf",
      "input_file_name": "doc1.pdf",
      "output_file_name": "merged_abc123.pdf",
      "input_file_size": 1048576,
      "output_file_size": 524288,
      "status": "success",
      "created_at": "2026-07-15T10:30:00Z"
    }
  ],
  "from": 1,
  "to": 15,
  "total": 127,
  "per_page": 15,
  "last_page": 9
}
```

---

### Download Endpoint

```
GET /process/download/{history_id}
Authorization: Bearer {session_token}
```

**Success (200 OK)**:
- Returns file as attachment
- User must own the history record

**Errors**:
- 404: History not found or not owned by user
- 404: Output file expired or deleted

---

## Environment Configuration

### Required Variables

```env
# Application
APP_NAME=YUFILE
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yufile.com

# Database
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=yufile
DB_USERNAME=root
DB_PASSWORD=secret

# Cache & Session
CACHE_STORE=redis
SESSION_DRIVER=database
QUEUE_CONNECTION=redis

# File Storage
FILESYSTEM_DISK=public

# Mail
MAIL_MAILER=mailgun
MAIL_HOST=smtp.mailgun.org
MAIL_PORT=587
MAIL_USERNAME=your-email@mailgun.org
MAIL_PASSWORD=your-password

# Redis (if using)
REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379
```

---

## Deployment

### Server Requirements

- PHP >= 8.3
- MySQL 8.0+ or PostgreSQL
- Redis (recommended)
- 10GB+ disk space
- 2GB+ RAM minimum

### Step-by-Step Deployment

```bash
# 1. Clone repository
git clone <repo-url> /var/www/yufile
cd /var/www/yufile

# 2. Install dependencies
composer install --optimize-autoloader --no-dev
npm install --legacy-peer-deps
npm run build

# 3. Configure environment
cp .env.production .env
php artisan key:generate

# 4. Setup database
php artisan migrate --force
php artisan db:seed --class=ProductionSeeder

# 5. Setup storage
chmod -R 775 storage bootstrap/cache
php artisan storage:link

# 6. Cache configuration
php artisan config:cache
php artisan route:cache
php artisan view:cache

# 7. Start queue worker
php artisan queue:work --daemon

# 8. Setup supervisor for queue
# Create /etc/supervisor/conf.d/yufile.conf (see below)

# 9. Setup cron for scheduling
# Add to crontab: * * * * * cd /var/www/yufile && php artisan schedule:run >> /dev/null 2>&1
```

### Supervisor Configuration

**File**: `/etc/supervisor/conf.d/yufile.conf`

```ini
[program:yufile-queue]
process_name=%(program_name)s_%(process_num)02d
command=php /var/www/yufile/artisan queue:work redis --sleep=3 --tries=3 --timeout=90
autostart=true
autorestart=true
user=www-data
numprocs=4
redirect_stderr=true
stdout_logfile=/var/www/yufile/storage/logs/queue.log
stopwaitsecs=3600
```


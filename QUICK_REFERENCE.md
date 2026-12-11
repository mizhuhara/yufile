# YUFILE Quick Reference Guide

## Project at a Glance

**Type**: Laravel SaaS Platform  
**Status**: 85% Complete - Production Ready  
**Test Coverage**: 51/51 Tests Passing (100%)  
**Total Features**: 26 Tools + Admin Panel + User Dashboard  

---

## Core Statistics

| Metric | Count |
|--------|-------|
| Laravel Routes | 129 |
| Database Models | 11 |
| Database Tables | 16 |
| Service Classes | 4 |
| File Processing Tools | 26 |
| Controller Classes | 8+ |
| Blade Views | 60+ |
| Unit/Feature Tests | 51 |
| PHP Dependencies | 20+ |

---

## The 26 Processing Tools

### PDF Tools (11)
```
1. Merge PDF          - Combine multiple PDFs
2. Split PDF          - Extract individual pages
3. Compress PDF       - Reduce file size
4. Rotate PDF         - Rotate pages
5. Unlock PDF         - Remove password
6. Protect PDF        - Add password
7. Watermark PDF      - Add text watermark
8. Remove Pages       - Delete specific pages
9. Extract Pages      - Extract specific pages
10. Page Number       - Add page numbering
11. Organize PDF      - Reorder pages
```

### Image Tools (9)
```
1. Compress Image     - Reduce size
2. Resize Image       - Scale to dimensions
3. Crop Image         - Extract region
4. Rotate Image       - Rotate by angle
5. JPG to PNG         - Format conversion
6. PNG to JPG         - Format conversion
7. WebP to JPG        - Format conversion
8. JPG to WebP        - Format conversion
9. PNG to WebP        - Format conversion
```

### Office Tools (4)
```
1. Word to PDF        - Convert DOCX
2. Excel to PDF       - Convert XLSX
3. PowerPoint to PDF  - Convert PPTX
4. PDF to Image       - Extract pages as images
```

### Archive Tools (2)
```
1. ZIP Creator        - Compress files
2. ZIP Extractor      - Extract files
```

---

## File Locations Reference

### Most Important Files

| File | Purpose | Lines |
|------|---------|-------|
| `app/Http/Controllers/ProcessController.php` | Core processing logic | 561 |
| `app/Services/PdfService.php` | PDF operations | 294 |
| `routes/web.php` | All HTTP routes | 129 |
| `database/migrations/*.php` | Schema definitions | 16 files |
| `resources/views/tools/` | Tool interfaces | 60+ files |

### Key Configuration Files

```
.env                     - Environment variables
config/app.php          - Application config
config/database.php     - Database config
config/filesystems.php  - Storage config
phpunit.xml             - Test configuration
vite.config.js          - Asset bundling
```

### Testing Files

```
tests/Unit/              - Service logic tests
tests/Feature/           - User flow tests
tests/CreatesApplication.php - Base test class
```

---

## Authentication System

### User Model Hierarchy

```
User
├─ is_admin (boolean) → Admin access
├─ email → Unique login identifier
├─ password → Hashed with bcrypt
└─ created_at / updated_at → Timestamps

Subscription (per User)
├─ tier → free/pro/premium
├─ max_file_size → 52MB/500MB/5GB
└─ daily_processing_limit → 20/200/unlimited
```

### Login Flow

```
1. User enters email + password
2. AuthController validates (Auth::attempt)
3. Session created in database
4. Redirect to /dashboard
5. auth()->check() returns true on protected routes
```

### Admin Flag

```
// To make user admin:
User::find(1)->update(['is_admin' => true]);

// In routes:
middleware(['auth', 'admin']) // Checks both
```

---

## Processing Pipeline

### 5-Step Process

```
1. VALIDATE
   ├─ File exists?
   ├─ File size ≤ limit?
   └─ Daily limit not exceeded?

2. STORE
   ├─ Save to storage/app/private/temp/
   └─ Generate unique temp directory

3. PROCESS
   ├─ Route to service (PDF/Image/Office/Archive)
   ├─ Execute tool-specific method
   └─ Create output in storage/app/public/

4. LOG
   ├─ Create ProcessingHistory record
   ├─ Store user_id, tool_name, status
   └─ Include file sizes & timestamps

5. RESPOND
   ├─ Return JSON with download_url
   ├─ Include history_id for tracking
   └─ Client can download immediately
```

---

## Database Schema (Quick Reference)

### Core Tables

**users**
```sql
id, name, email, password, is_admin, created_at, updated_at
```

**subscriptions**
```sql
id, user_id, tier, max_file_size, daily_processing_limit, created_at
```

**processing_history**
```sql
id, user_id, tool_name, tool_category, status, 
input_file_name, output_file_name, input_file_size, 
output_file_size, error_message, ip_address, created_at
```

**user_files**
```sql
id, user_id, file_name, file_path, file_size, is_favorite, created_at
```

**tools**
```sql
id, category_id, name, slug, description, created_at
```

**categories**
```sql
id, name, slug, description, icon, created_at
```

### Supporting Tables

```
favorites       - User favorite tools
downloads       - Download tracking
contacts        - Contact form submissions
faqs            - FAQ entries
settings        - System configuration
notifications   - User notifications
```

---

## API Quick Reference

### Main Endpoints

| Method | Endpoint | Auth | Purpose |
|--------|----------|------|---------|
| POST | `/process/{category}/{tool}` | No | Process files |
| GET | `/history` | Yes | Get user history |
| GET | `/process/download/{id}` | Yes | Download file |
| GET | `/dashboard` | Yes | User dashboard |
| GET | `/admin` | Yes+Admin | Admin dashboard |
| POST | `/login` | No | User login |
| POST | `/register` | No | User signup |

### Request Example

```bash
curl -X POST http://yufile.test/process/pdf/merge-pdf \
  -F "files=@doc1.pdf" \
  -F "files=@doc2.pdf"
```

### Response Example

```json
{
  "success": true,
  "download_url": "/storage/merged_xyz123.pdf",
  "output_name": "merged_xyz123.pdf",
  "size": 2097152,
  "message": "Processing complete!",
  "history_id": 42
}
```

---

## Development Commands

### Setup
```bash
composer install          # Install PHP dependencies
npm install              # Install Node dependencies
php artisan migrate      # Run database migrations
composer run dev         # Start dev server
```

### Testing
```bash
composer test                    # Run all tests
php artisan test -v             # Run with verbose output
php artisan test tests/Feature/ # Run feature tests only
```

### Cache
```bash
php artisan cache:clear         # Clear all cache
php artisan config:cache        # Cache config
php artisan route:cache         # Cache routes
php artisan view:cache          # Cache views
```

### Database
```bash
php artisan migrate             # Run migrations
php artisan migrate:rollback    # Undo last batch
php artisan migrate:fresh       # Reset & run all
php artisan tinker              # Interactive shell
```

### Cleanup
```bash
php artisan storage:link        # Link public storage
php artisan queue:work          # Start queue worker
php artisan schedule:run        # Run scheduled tasks
```

---

## Folder Structure Visualization

```
storage/
├─ app/
│  ├─ private/temp/          ← Uploaded files (temporary)
│  │  ├─ pdf_xxxxx/
│  │  ├─ img_xxxxx/
│  │  ├─ office_xxxxx/
│  │  └─ archive_xxxxx/
│  │
│  └─ public/                ← Processed output (downloadable)
│     ├─ merged_xxxxx.pdf
│     ├─ compressed_xxxxx.jpg
│     └─ archive_xxxxx.zip
│
├─ logs/
│  └─ laravel.log           ← Application logs
│
└─ framework/
   ├─ cache/                 ← Cache files
   ├─ sessions/              ← Session data
   └─ views/                 ← Compiled views
```

---

## Rate Limiting Strategy

### How It Works

```
Each Request:
├─ If authenticated:
│  └─ Count today's processes for user
│     └─ Compare to subscription.daily_processing_limit
└─ If guest:
   └─ Count today's processes for IP
      └─ Compare to hardcoded 20 limit

If limit exceeded:
└─ Return HTTP 429 (Too Many Requests)
```

### Subscription Tiers

```
FREE:
├─ Max file size: 52 MB
└─ Daily limit: 20 processes

PRO:
├─ Max file size: 500 MB
└─ Daily limit: 200 processes

PREMIUM:
├─ Max file size: 5 GB
└─ Daily limit: Unlimited
```

---

## Testing Quick Start

### Run Tests

```bash
composer test              # All tests
php artisan test Feature/  # Feature tests only
```

### Test Structure

```
tests/
├─ Feature/
│  ├─ AuthenticationTest
│  ├─ FileProcessingTest
│  ├─ AdminPanelTest
│  └─ RateLimitingTest
│
└─ Unit/
   ├─ PdfServiceTest
   ├─ ImageServiceTest
   └─ ArchiveServiceTest
```

### Writing a Test

```php
public function test_user_can_merge_pdfs()
{
    $user = User::factory()->create();
    
    $response = $this->actingAs($user)->post('/process/pdf/merge-pdf', [
        'files' => [
            UploadedFile::fake()->create('doc1.pdf'),
            UploadedFile::fake()->create('doc2.pdf'),
        ]
    ]);
    
    $response->assertStatus(200);
    $response->assertJsonStructure(['success', 'download_url']);
}
```

---

## Debugging Tips

### Check Logs

```bash
tail -f storage/logs/laravel.log     # Live logs
```

### Interactive Debugging

```bash
php artisan tinker

# Query examples:
>>> User::count()
>>> ProcessingHistory::latest()->first()
>>> Tool::with('category')->get()
>>> DB::table('users')->where('is_admin', true)->get()
```

### Common Issues

| Issue | Cause | Fix |
|-------|-------|-----|
| 404 on download | APP_URL wrong | Update .env APP_URL |
| Rate limit bypass | Logic error | Check ProcessingHistory query |
| Admin denied | Not is_admin | Set is_admin = 1 |
| PDF fails | File corrupted | Test with sample file |
| Tests fail | Migration error | php artisan migrate:fresh --env=testing |

---

## Key Architecture Decisions

### Service Layer Pattern
```
ProcessController
    ↓
Service (PdfService, ImageService, etc.)
    ↓
External Libraries (TCPDF, Intervention, PHPOffice)
    ↓
File Output
```

Benefits:
- Easy to test services independently
- Reusable business logic
- Clean separation of concerns

### Database-Driven Rate Limiting
```
Query ProcessingHistory table
Count records for today
Compare to subscription limit
```

Benefits:
- Works across multiple servers
- Accurate for distributed systems
- Simple to audit

### Eager Model Loading
```
// DON'T:
foreach (ProcessingHistory::all() as $history)
    echo $history->user->email;  // N+1 queries!

// DO:
foreach (ProcessingHistory::with('user')->get() as $history)
    echo $history->user->email;  // 2 queries total
```

---

## High Priority TODO

### 1. Queue Jobs (CRITICAL)
- [ ] Create ProcessPdfJob, ProcessImageJob, etc.
- [ ] Move processing to background jobs
- [ ] Update UI for real-time progress
- [ ] Setup queue worker

### 2. Email Verification (CRITICAL)
- [ ] Send verification email on signup
- [ ] Add verified_at to users table
- [ ] Require verification before use

### 3. Signed URLs (CRITICAL)
- [ ] Generate temporary download links
- [ ] Add expiration (1 hour default)
- [ ] Invalidate after download

### 4. Monitoring (IMPORTANT)
- [ ] Setup Sentry for error tracking
- [ ] Add performance monitoring
- [ ] Create admin alerts dashboard

---

## Deployment Checklist

- [ ] Set APP_ENV=production
- [ ] Set APP_DEBUG=false
- [ ] Run php artisan migrate --force
- [ ] Run php artisan config:cache
- [ ] Run php artisan route:cache
- [ ] Setup file permissions (775 on storage)
- [ ] Configure mail service
- [ ] Setup queue worker (supervisor)
- [ ] Enable HTTPS/SSL
- [ ] Setup backups
- [ ] Test file downloads
- [ ] Monitor logs daily

---

## Support & Resources

### Documentation Files
- `PROJECT_ANALYSIS.md` - Complete project overview
- `ARCHITECTURE.md` - System design & diagrams
- `IMPLEMENTATION_GUIDE.md` - How to add features
- `TROUBLESHOOTING_API.md` - Common issues & fixes

### Laravel Docs
- https://laravel.com/docs/13
- https://laravel.com/api/13

### Libraries Used
- TCPDF: PDF generation
- Intervention/Image: Image manipulation
- PHPOffice: Office document handling


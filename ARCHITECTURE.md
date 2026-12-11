# YUFILE Architecture & Technical Deep Dive

## System Architecture Diagram

```
┌─────────────────────────────────────────────────────────────────┐
│                         CLIENT LAYER                             │
├─────────────────────────────────────────────────────────────────┤
│  Browser (Blade Templates + Alpine.js + Tailwind CSS)           │
│  ├── Tool Pages (26 views)                                       │
│  ├── Dashboard (User & Admin)                                    │
│  ├── Auth Pages (Login, Register, Reset Password)               │
│  └── Static Pages (Home, Pricing, About, FAQ, Contact)          │
└──────────────────────────┬──────────────────────────────────────┘
                           │ HTTP/AJAX
┌──────────────────────────▼──────────────────────────────────────┐
│                      ROUTING LAYER                               │
├──────────────────────────────────────────────────────────────────┤
│  routes/web.php (129 routes)                                     │
│  ├── Public Routes (7 static pages)                              │
│  ├── Auth Routes (Login, Register, Password Reset)              │
│  ├── Protected Routes (Auth Middleware) - 8 user routes         │
│  ├── Tool Routes (26 GET endpoints for tool pages)              │
│  ├── Processing Route (1 POST /process/{category}/{tool})       │
│  └── Admin Routes (Admin Middleware) - 13 CRUD routes           │
└──────────────────────────┬──────────────────────────────────────┘
                           │
┌──────────────────────────▼──────────────────────────────────────┐
│                   CONTROLLER LAYER                               │
├──────────────────────────────────────────────────────────────────┤
│  ┌──────────────────────────────────────────────────────┐        │
│  │ ProcessController (561 lines - CORE)                │        │
│  ├──────────────────────────────────────────────────────┤        │
│  │ process()       → Route handler for all tools        │        │
│  │ history()       → Get user's processing history      │        │
│  │ download()      → Download processed files           │        │
│  │                                                      │        │
│  │ Private Handlers:                                    │        │
│  │ ├─ processPdf()     → Dispatch to 11 PDF tools      │        │
│  │ ├─ processImage()   → Dispatch to 9 image tools     │        │
│  │ ├─ processOffice()  → Dispatch to 4 office tools    │        │
│  │ └─ processArchive() → Dispatch to 2 archive tools   │        │
│  │                                                      │        │
│  │ Handler Methods (26 total):                         │        │
│  │ └─ handlePdf*()   (11)    / handleImage*()    (9)   │        │
│  │    handleOffice*() (4)    / handleZip*()      (2)   │        │
│  └──────────────────────────────────────────────────────┘        │
│                                                                   │
│  AuthController        DashboardController    ToolController    │
│  ├─ login()           ├─ index()             ├─ mergePdf()      │
│  ├─ register()        ├─ history()           ├─ splitPdf()      │
│  ├─ logout()          ├─ favorites()         ├─ ... (26 views)  │
│  └─ resetPassword()   └─ profile()                              │
│                                                                   │
│  Admin Controllers (CRUD):                                       │
│  ├─ AdminController   ├─ UserController     ├─ FaqController   │
│  ├─ SettingController ├─ ContactController  └─ ProcessHistory  │
└──────────────────────────┬──────────────────────────────────────┘
                           │ Calls
┌──────────────────────────▼──────────────────────────────────────┐
│                   SERVICE LAYER (Business Logic)                 │
├──────────────────────────────────────────────────────────────────┤
│                                                                   │
│  ┌─────────────┐  ┌──────────────┐  ┌──────────────┐            │
│  │ PdfService  │  │ ImageService │  │OfficeService│            │
│  │ (294 lines) │  │              │  │             │            │
│  ├─────────────┤  ├──────────────┤  ├──────────────┤            │
│  │ merge()     │  │ compress()   │  │wordToPdf()   │            │
│  │ split()     │  │ resize()     │  │excelToPdf()  │            │
│  │ compress()  │  │ crop()       │  │pptToPdf()    │            │
│  │ rotate()    │  │ rotate()     │  │pdfToImages() │            │
│  │ unlock()    │  │ convert()    │  └──────────────┘            │
│  │ protect()   │  └──────────────┘                              │
│  │ watermark() │                   ┌──────────────┐            │
│  │ removePages│  Uses TCPDF   Uses   │Archive       │            │
│  │ extractPages                    │Service       │            │
│  │ pageNumber()Intervention/Image   ├──────────────┤            │
│  │ organize() │                    │ createZip()  │            │
│  └─────────────┘                    │ extractZip() │            │
│                                     └──────────────┘            │
│        Uses: setasign/fpdi          Uses: PHPOffice libs        │
│                                     Uses: ZipArchive            │
└──────────────────────────┬──────────────────────────────────────┘
                           │ Query/Persist
┌──────────────────────────▼──────────────────────────────────────┐
│                    MODEL LAYER (Data Access)                     │
├──────────────────────────────────────────────────────────────────┤
│  ┌──────────────────────────────────────────────────────┐        │
│  │ 11 Eloquent Models with relationships               │        │
│  ├──────────────────────────────────────────────────────┤        │
│  │ User                      Subscription               │        │
│  │ ├─ hasMany(Subscription)  ├─ belongsTo(User)       │        │
│  │ ├─ hasMany(UserFile)      └─ (tier, limits)        │        │
│  │ ├─ hasMany(ProcessHistory)                          │        │
│  │ ├─ hasMany(Favorite)      Tool        Category      │        │
│  │ ├─ hasMany(Download)      ├─ belongsTo│─ hasMany   │        │
│  │ ├─ hasMany(Contact)       │  (Category) (Tool)      │        │
│  │ └─ isAdmin (flag)         └─ (slug)                 │        │
│  │                                                      │        │
│  │ UserFile              ProcessingHistory             │        │
│  │ ├─ belongsTo(User)    ├─ belongsTo(User)            │        │
│  │ ├─ file_path          ├─ tool_name / category       │        │
│  │ ├─ file_size          ├─ status (success/failed)    │        │
│  │ └─ is_favorite        └─ ip_address (guest tracking)│        │
│  │                                                      │        │
│  │ Favorite  Download  Contact  Faq  Setting           │        │
│  │ (user preferences, logs, forms, content, config)    │        │
│  └──────────────────────────────────────────────────────┘        │
└──────────────────────────┬──────────────────────────────────────┘
                           │ SQL Queries
┌──────────────────────────▼──────────────────────────────────────┐
│                    DATABASE LAYER                                │
├──────────────────────────────────────────────────────────────────┤
│  SQLite (Development) / MySQL (Production)                       │
│  ├─ 11 Tables (users, subscriptions, user_files, etc.)           │
│  ├─ 16 Migrations (all run successfully)                         │
│  ├─ Indexes on: user_id, created_at, tool_category              │
│  └─ Foreign keys with cascading deletes                          │
└──────────────────────────────────────────────────────────────────┘
```

---

## File Processing Flow Diagram

```
User Upload Request (POST /process/{category}/{tool})
        │
        ▼
┌──────────────────────────────────┐
│ ProcessController::process()     │
├──────────────────────────────────┤
│ 1. Check Authentication          │
│    ├─ If authenticated:          │
│    │  └─ Use subscription limits │
│    └─ If guest:                  │
│       └─ Use IP-based limits     │
└──────────────────────────────────┘
        │
        ▼
┌──────────────────────────────────┐
│ Validate Rate Limits             │
├──────────────────────────────────┤
│ Query ProcessingHistory:         │
│ ├─ Count today's processes       │
│ ├─ Compare to daily_limit        │
│ └─ Reject if exceeded (HTTP 429) │
└──────────────────────────────────┘
        │
        ▼
┌──────────────────────────────────┐
│ Validate Files                   │
├──────────────────────────────────┤
│ ├─ Check file exists             │
│ ├─ Check file_size ≤ max_size   │
│ ├─ Normalize to array            │
│ └─ Store to temp directory       │
└──────────────────────────────────┘
        │
        ▼
┌──────────────────────────────────┐
│ Route to Category Handler        │
├──────────────────────────────────┤
│ match($category) {               │
│   'pdf'     → processPdf()       │
│   'image'   → processImage()     │
│   'office'  → processOffice()    │
│   'archive' → processArchive()   │
│ }                                │
└──────────────────────────────────┘
        │
        ├─ Example: PDF Merge
        │
        ▼
┌──────────────────────────────────┐
│ handlePdfMerge()                 │
├──────────────────────────────────┤
│ 1. Store temp files              │
│ 2. Call PdfService::merge()      │
│ 3. Returns output path           │
│ 4. Cleanup temp files            │
└──────────────────────────────────┘
        │
        ▼
┌──────────────────────────────────┐
│ PdfService::merge()              │
├──────────────────────────────────┤
│ 1. Create new TCPDF instance     │
│ 2. For each input file:          │
│    ├─ Set source file            │
│    ├─ For each page:             │
│    │  ├─ Import page template    │
│    │  ├─ Add page to output      │
│    │  └─ Use template            │
│    └─ Output to file             │
│ 3. Return output path            │
└──────────────────────────────────┘
        │
        ▼
┌──────────────────────────────────┐
│ Verify Output File               │
├──────────────────────────────────┤
│ file_exists($output)?            │
│ ├─ Yes → Continue                │
│ └─ No → Throw exception          │
└──────────────────────────────────┘
        │
        ▼
┌──────────────────────────────────┐
│ Log Processing History           │
├──────────────────────────────────┤
│ Create ProcessingHistory record: │
│ ├─ user_id                       │
│ ├─ tool_name / category          │
│ ├─ input_file_name               │
│ ├─ output_file_name              │
│ ├─ input/output file size        │
│ ├─ status: 'success'             │
│ ├─ ip_address                    │
│ └─ created_at                    │
└──────────────────────────────────┘
        │
        ▼
┌──────────────────────────────────┐
│ Return JSON Response             │
├──────────────────────────────────┤
│ {                                │
│   "success": true,               │
│   "download_url": "/storage/...", │
│   "output_name": "merged.pdf",   │
│   "size": 1048576,               │
│   "history_id": 123              │
│ }                                │
└──────────────────────────────────┘
        │
        ▼
    User receives file
```

---

## Authentication Flow

```
POST /login (or /register)
    │
    ▼
LoginRequest (Form Validation)
├─ email: required|email|exists:users
├─ password: required|min:6
└─ remember: optional|boolean
    │
    ▼
AuthController::login()
├─ Validate credentials (Auth::attempt)
├─ If success:
│  ├─ Create session
│  ├─ Emit LoginEvent (if configured)
│  └─ Redirect to /dashboard
└─ If failed:
   ├─ Log failure
   └─ Redirect back with error
    │
    ▼
Session-based Auth
├─ Stored in database (SESSION_DRIVER=database)
├─ Valid for SESSION_LIFETIME (120 minutes)
└─ Can be remembered via cookie
    │
    ▼
Protected Routes (middleware: auth)
├─ auth()->check() returns true
├─ auth()->user() returns User model
└─ Unauthorized requests redirected to /login
```

---

## Data Flow: User Dashboard

```
GET /dashboard
    │
    ▼
DashboardController::index()
    │
    ├─ $user = auth()->user()
    │
    ├─ Statistics:
    │  ├─ Total uploads: $user->userFiles()->count()
    │  ├─ Processing count: $user->processingHistory()->count()
    │  └─ Storage used: $user->userFiles()->sum('file_size')
    │
    ├─ Recent history: $user->processingHistory()
    │  │                         ->latest()
    │  │                         ->limit(10)
    │  │                         ->get()
    │  │
    │  └─ Render view with data
    │
    ▼
resources/views/user/dashboard.blade.php
    │
    ├─ Display stats cards
    ├─ Show recent tools used
    ├─ Show storage progress bar
    ├─ Quick links to favorite tools
    └─ Link to detailed history page

Alternative: GET /history (JSON API)
    ├─ Called by AJAX with filters
    ├─ Returns paginated JSON
    └─ Displayed in dynamic table
```

---

## Admin Panel Access Control

```
middleware: ['auth', 'admin']
    │
    ├─ First: auth() checks if logged in
    │  └─ If not → redirect to /login
    │
    └─ Second: admin() checks is_admin flag
       └─ If is_admin == false → abort(403)

AdminMiddleware::handle()
├─ if (!auth()->check()) → redirect('/login')
├─ if (!auth()->user()->is_admin) → abort(403)
└─ else → continue

Admin Routes (all protected):
├─ GET /admin → AdminController::dashboard()
├─ /admin/users/* → UserController (CRUD)
├─ /admin/faqs/* → FaqController (CRUD)
├─ /admin/settings/* → SettingController
└─ /admin/contacts/* → ContactController (Read/Delete)
```

---

## File Storage Architecture

```
storage/
├─ app/
│  ├─ private/                  (Uploaded files - not web accessible)
│  │  └─ temp/
│  │     ├─ pdf_xxxxx/          (Temp folder per PDF operation)
│  │     ├─ img_xxxxx/          (Temp folder per image operation)
│  │     ├─ office_xxxxx/       (Temp folder per office operation)
│  │     └─ archive_xxxxx/      (Temp folder per archive operation)
│  │
│  └─ public/                   (Processed output - web accessible)
│     ├─ merged_xxxxx.pdf
│     ├─ compressed_xxxxx.pdf
│     ├─ resized_xxxxx.jpg
│     ├─ extracted_xxxxx.zip
│     └─ ... (output files)
│
├─ framework/
│  ├─ cache/                    (Blade cache)
│  ├─ sessions/                 (Session files)
│  └─ views/                    (Compiled views)
│
└─ logs/
   └─ laravel.log              (Application logs)

Storage URLs:
├─ Private temp: Not directly accessible
├─ Public output: /storage/merged_xxxxx.pdf
│                 (via Storage::disk('public')->url())
└─ Download route: /process/download/{id}
                   (authenticated, serves from private)
```

---

## Rate Limiting Strategy

```
ProcessController::process()
├─ If authenticated user:
│  │
│  └─ $subscription = $user->getOrCreateSubscription()
│     ├─ max_file_size: from subscription tier
│     ├─ daily_processing_limit: from subscription tier
│     │
│     └─ Query: ProcessingHistory
│        └─ where('user_id', $user->id)
│           ->whereDate('created_at', today())
│           ->count()
│        │
│        ├─ If >= daily_processing_limit
│        │  └─ Return 429 (Too Many Requests)
│        │     "Daily processing limit reached. Upgrade to Pro."
│        │
│        └─ Else → Continue processing
│
└─ If guest:
   │
   └─ $ip = $request->ip()
      │
      └─ Query: ProcessingHistory
         └─ where('ip_address', $ip)
            ->whereNull('user_id')
            ->whereDate('created_at', today())
            ->count()
         │
         ├─ If >= 20 (hardcoded limit)
         │  └─ Return 429
         │     "Guest daily limit reached. Please sign up."
         │
         └─ Else → Continue processing

Subscription Tiers (from Subscription model):
├─ Free:    max_file_size: 52MB, daily_limit: 20
├─ Pro:     max_file_size: 500MB, daily_limit: 200
└─ Premium: max_file_size: 5GB, daily_limit: unlimited
```

---

## Test Architecture

```
tests/
├─ Unit/
│  ├─ PdfServiceTest
│  ├─ ImageServiceTest
│  ├─ OfficeServiceTest
│  ├─ ArchiveServiceTest
│  └─ [Other unit tests]
│
├─ Feature/
│  ├─ AuthenticationTest
│  │  ├─ test_login_page_loads()
│  │  ├─ test_user_can_login()
│  │  ├─ test_user_can_register()
│  │  └─ test_password_reset_works()
│  │
│  ├─ FileProcessingTest
│  │  ├─ test_pdf_merge_works()
│  │  ├─ test_image_resize_works()
│  │  ├─ test_rate_limiting_enforced()
│  │  └─ test_processing_history_logged()
│  │
│  ├─ AdminPanelTest
│  │  ├─ test_admin_can_view_users()
│  │  ├─ test_non_admin_cannot_access()
│  │  └─ test_admin_can_manage_faqs()
│  │
│  └─ [Other feature tests]
│
├─ CreatesApplication.php    (Base test class)
└─ TestCase.php              (Extends CreatesApplication)

phpunit.xml:
├─ bootstrap: vendor/autoload.php
├─ Test suites: Unit + Feature
├─ Coverage source: app/
└─ Database: sqlite (:memory:)
```

---

## Request/Response Examples

### Example 1: PDF Merge Request

```http
POST /process/pdf/merge-pdf HTTP/1.1
Content-Type: multipart/form-data

--boundary
Content-Disposition: form-data; name="files"; filename="doc1.pdf"

[binary PDF data]
--boundary
Content-Disposition: form-data; name="files"; filename="doc2.pdf"

[binary PDF data]
--boundary--
```

**Response (200 OK)**:
```json
{
  "success": true,
  "download_url": "/storage/merged_66a4f32b.pdf",
  "output_name": "merged_66a4f32b.pdf",
  "size": 2097152,
  "message": "Processing complete! Your file is ready for download.",
  "history_id": 42
}
```

---

### Example 2: Rate Limit Exceeded

```http
POST /process/image/compress-image HTTP/1.1
(after 20 guest requests today)
```

**Response (429 Too Many Requests)**:
```json
{
  "error": "Guest daily limit reached. Please sign up for a free account to continue."
}
```

---

### Example 3: Admin User Listing

```http
GET /admin/users HTTP/1.1
Authorization: Bearer [session_token]
```

**Response (200 OK)**:
```json
{
  "current_page": 1,
  "data": [
    {
      "id": 1,
      "name": "John Doe",
      "email": "john@example.com",
      "is_admin": true,
      "created_at": "2026-07-01T10:00:00Z"
    },
    {
      "id": 2,
      "name": "Jane Smith",
      "email": "jane@example.com",
      "is_admin": false,
      "created_at": "2026-07-05T14:30:00Z"
    }
  ],
  "total": 42,
  "per_page": 15
}
```

---

## Middleware Stack

```
Global Middleware (applied to all requests):
├─ TrustProxies
├─ HandleCors
└─ PreventRequestsDuringMaintenance

Route Groups:
├─ guest middleware (for /login, /register routes)
│  └─ Redirects authenticated users to /dashboard
│
├─ auth middleware (for protected routes)
│  └─ Redirects guests to /login
│
└─ admin middleware (for admin routes)
   └─ Checks is_admin flag, aborts if false
```


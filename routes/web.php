<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Web\HomeController;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\ToolController;
use App\Http\Controllers\FileController;
use App\Http\Controllers\ProcessController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\ContactController as AdminContactController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ProcessingHistoryController;

// ========================
// Public Routes
// ========================

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/tools', [HomeController::class, 'tools'])->name('tools');
Route::get('/pricing', [HomeController::class, 'pricing'])->name('pricing');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/faq', [HomeController::class, 'faq'])->name('faq');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::post('/contact', [HomeController::class, 'submitContact'])->name('contact.submit');

// ========================
// Auth Routes
// ========================
Route::middleware('guest')->group(function () {
    Route::get('/login', function () { return view('auth.login'); })->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', function () { return view('auth.register'); })->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    // Password Reset
    Route::get('/forgot-password', [AuthController::class, 'forgotPassword'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'showReset'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
});

Route::middleware(['auth'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/history', [DashboardController::class, 'history'])->name('dashboard.history');
    Route::get('/dashboard/favorites', [DashboardController::class, 'favorites'])->name('dashboard.favorites');
    Route::get('/dashboard/profile', [DashboardController::class, 'profile'])->name('dashboard.profile');
    Route::get('/dashboard/settings', [DashboardController::class, 'settings'])->name('user.settings');

    // File Management
    Route::post('/files/upload', [FileController::class, 'upload'])->name('files.upload');
    Route::get('/files', [FileController::class, 'index'])->name('files.index');
    Route::get('/files/{id}/download', [FileController::class, 'download'])->name('files.download');
    Route::delete('/files/{id}', [FileController::class, 'destroy'])->name('files.destroy');
    Route::patch('/files/{id}/favorite', [FileController::class, 'toggleFavorite'])->name('files.toggleFavorite');

    // File Processing (auth required for history)
    Route::get('/history', [ProcessController::class, 'history'])->name('process.history');
    Route::get('/process/download/{id}', [ProcessController::class, 'download'])->name('process.download');
});

// ========================
// Tool Processing (Public - works for guests & logged in users)
// ========================
Route::post('/process/{category}/{tool}', [ProcessController::class, 'process'])->name('process.tool');

// ========================
// Tool Routes
// ========================
Route::prefix('tools')->group(function () {
    // PDF Tools
    Route::get('/merge-pdf', [ToolController::class, 'mergePdf'])->name('tools.pdf.merge');
    Route::get('/split-pdf', [ToolController::class, 'splitPdf'])->name('tools.pdf.split');
    Route::get('/compress-pdf', [ToolController::class, 'compressPdf'])->name('tools.pdf.compress');
    Route::get('/rotate-pdf', [ToolController::class, 'rotatePdf'])->name('tools.pdf.rotate');
    Route::get('/unlock-pdf', [ToolController::class, 'unlockPdf'])->name('tools.pdf.unlock');
    Route::get('/protect-pdf', [ToolController::class, 'protectPdf'])->name('tools.pdf.protect');
    Route::get('/watermark-pdf', [ToolController::class, 'watermarkPdf'])->name('tools.pdf.watermark');
    Route::get('/remove-pages', [ToolController::class, 'removePages'])->name('tools.pdf.remove-pages');
    Route::get('/extract-pages', [ToolController::class, 'extractPages'])->name('tools.pdf.extract-pages');
    Route::get('/page-number', [ToolController::class, 'pageNumber'])->name('tools.pdf.page-number');
    Route::get('/organize-pdf', [ToolController::class, 'organizePdf'])->name('tools.pdf.organize');

    // Image Tools
    Route::get('/compress-image', [ToolController::class, 'compressImage'])->name('tools.image.compress');
    Route::get('/resize-image', [ToolController::class, 'resizeImage'])->name('tools.image.resize');
    Route::get('/crop-image', [ToolController::class, 'cropImage'])->name('tools.image.crop');
    Route::get('/rotate-image', [ToolController::class, 'rotateImage'])->name('tools.image.rotate');
    Route::get('/convert-jpg-png', [ToolController::class, 'convertJpgPng'])->name('tools.image.jpg-to-png');
    Route::get('/convert-png-jpg', [ToolController::class, 'convertPngJpg'])->name('tools.image.png-to-jpg');
    Route::get('/convert-webp-jpg', [ToolController::class, 'convertWebpJpg'])->name('tools.image.webp-to-jpg');
    Route::get('/convert-jpg-webp', [ToolController::class, 'convertJpgWebp'])->name('tools.image.jpg-to-webp');
    Route::get('/convert-png-webp', [ToolController::class, 'convertPngWebp'])->name('tools.image.png-to-webp');

    // Office Tools
    Route::get('/word-to-pdf', [ToolController::class, 'wordToPdf'])->name('tools.office.word-to-pdf');
    Route::get('/excel-to-pdf', [ToolController::class, 'excelToPdf'])->name('tools.office.excel-to-pdf');
    Route::get('/powerpoint-to-pdf', [ToolController::class, 'powerpointToPdf'])->name('tools.office.powerpoint-to-pdf');
    Route::get('/pdf-to-image', [ToolController::class, 'pdfToImage'])->name('tools.office.pdf-to-image');

    // Archive Tools
    Route::get('/zip-creator', [ToolController::class, 'zipCreator'])->name('tools.archive.zip-creator');
    Route::get('/zip-extractor', [ToolController::class, 'zipExtractor'])->name('tools.archive.zip-extractor');
});

// ========================
// Admin Routes
// ========================
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/stats', [AdminController::class, 'getStats'])->name('stats');
    Route::get('/processing-history/latest', [ProcessingHistoryController::class, 'getLatest'])->name('processing-history.latest');
    Route::resource('users', UserController::class);
    Route::resource('processing-history', ProcessingHistoryController::class)->except(['create', 'store', 'edit', 'update']);

    // FAQs
    Route::resource('faqs', FaqController::class);

    // Settings
    Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
    Route::post('settings', [SettingController::class, 'update'])->name('settings.update');

    // Contacts
    Route::get('contacts', [AdminContactController::class, 'index'])->name('contacts.index');
    Route::get('contacts/{contact}', [AdminContactController::class, 'show'])->name('contacts.show');
    Route::delete('contacts/{contact}', [AdminContactController::class, 'destroy'])->name('contacts.destroy');
});

<?php

// =============================================================================
// ROUTES - web.php
// =============================================================================

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;


Route::get('/preview/page/{token}/{page}', [App\Http\Controllers\BookPreviewController::class, 'showPage'])
    ->name('book.page.view')
    ->middleware('signed');

// Public Catalog
Route::view('/about', 'about')->name('about');
Route::get('/catalog', [App\Http\Controllers\PublicBookController::class, 'index'])->name('catalog.index');
Route::get('/book/{id}', [App\Http\Controllers\PublicBookController::class, 'show'])->name('book.show');
Route::post('/book/{id}/favorite', [App\Http\Controllers\PublicBookController::class, 'toggleFavorite'])->name('book.favorite')->middleware('auth');
Route::post('/book/{id}/preview', [App\Http\Controllers\PublicBookController::class, 'startPreview'])->name('book.preview.start')->middleware('auth');
Route::get('/book/{id}/download', [App\Http\Controllers\PublicBookController::class, 'download'])->name('book.download')->middleware('auth');

// Shared Routes (All Authenticated Users)
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\AdminDashboardController::class, 'index'])->name('dashboard');

    // Book Requests (Submission)
    Route::post('/book-requests', [App\Http\Controllers\BookRequestController::class, 'store'])->name('book.requests.store');

    // Unified Requests & Notifications Center
    Route::get('/requests', [App\Http\Controllers\BookRequestController::class, 'index'])->name('requests.index');
    Route::get('/requests/{id}', [App\Http\Controllers\BookRequestController::class, 'show'])->name('requests.show');
    Route::post('/requests/{id}/message', [App\Http\Controllers\BookRequestController::class, 'sendMessage'])->name('requests.message'); // Admin/Student share this now if we handle permission in controller

    // Unified Update (Approvals) - Strictly Permissioned in Controller
    Route::put('/requests/{id}', [App\Http\Controllers\BookRequestController::class, 'update'])->name('requests.update');
    // Note: 'admin.requests.update' was used in modal, ensure views use 'requests.update'

    // Notifications (Redirect to requests center or keep for legacy?)
    // We can redirect /notifications to /requests
    Route::get('/notifications', function () {
        return redirect()->route('requests.index');
    })->name('notifications.index');

    Route::get('/notifications/{id}/read', [App\Http\Controllers\NotificationController::class, 'markAsRead'])->name('notifications.read');

    // Profile Routes
    Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [App\Http\Controllers\ProfileController::class, 'updatePassword'])->name('profile.password');

    // Experience
    Route::post('/profile/experience', [App\Http\Controllers\ProfileController::class, 'storeExperience'])->name('profile.experience.store');
    Route::put('/profile/experience/{experience}', [App\Http\Controllers\ProfileController::class, 'updateExperience'])->name('profile.experience.update');
    Route::delete('/profile/experience/{experience}', [App\Http\Controllers\ProfileController::class, 'destroyExperience'])->name('profile.experience.destroy');

    // Education
    Route::post('/profile/education', [App\Http\Controllers\ProfileController::class, 'storeEducation'])->name('profile.education.store');
    Route::put('/profile/education/{education}', [App\Http\Controllers\ProfileController::class, 'updateEducation'])->name('profile.education.update');
    Route::delete('/profile/education/{education}', [App\Http\Controllers\ProfileController::class, 'destroyEducation'])->name('profile.education.destroy');

    // Skills
    Route::post('/profile/skill', [App\Http\Controllers\ProfileController::class, 'storeSkill'])->name('profile.skill.store');
    Route::put('/profile/skill/{skill}', [App\Http\Controllers\ProfileController::class, 'updateSkill'])->name('profile.skill.update');
    Route::delete('/profile/skill/{skill}', [App\Http\Controllers\ProfileController::class, 'destroySkill'])->name('profile.skill.destroy');

    // Certificates
    Route::post('/profile/certificate', [App\Http\Controllers\ProfileController::class, 'storeCertificate'])->name('profile.certificate.store');
    Route::put('/profile/certificate/{certificate}', [App\Http\Controllers\ProfileController::class, 'updateCertificate'])->name('profile.certificate.update');
    Route::delete('/profile/certificate/{certificate}', [App\Http\Controllers\ProfileController::class, 'destroyCertificate'])->name('profile.certificate.destroy');

    // User Book Upload & Management
    Route::get('/books/upload', [App\Http\Controllers\UserBookController::class, 'create'])->name('books.upload');
    Route::post('/books/upload', [App\Http\Controllers\UserBookController::class, 'store'])->name('books.upload.store');
    
    Route::get('/my-books', [App\Http\Controllers\UserBookController::class, 'index'])->name('books.my_books');
    Route::get('/books/{id}/edit', [App\Http\Controllers\UserBookController::class, 'edit'])->name('books.edit');
    Route::put('/books/{id}', [App\Http\Controllers\UserBookController::class, 'update'])->name('books.update');
    Route::delete('/books/{id}', [App\Http\Controllers\UserBookController::class, 'destroy'])->name('books.destroy');

    // Rating & Feedback Routes
    Route::post('/books/{id}/rate', [App\Http\Controllers\PublicBookController::class, 'rateBook'])->name('book.rate');
    Route::post('/system/feedback', [App\Http\Controllers\PublicBookController::class, 'submitFeedback'])->name('system.feedback');
});

// 1. Super Admin ONLY Routes
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:Super Admin'])->group(function () {
    Route::resource('users', App\Http\Controllers\AdminUserController::class);
    Route::get('/audit-logs', [App\Http\Controllers\AdminAuditController::class, 'index'])->name('audit.index');
});

// 2. Library Admin & Super Admin Routes (Books & Categories)
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:Super Admin|Library Admin'])->group(function () {
    // Books & Categories Management
    Route::get('books/upload', [App\Http\Controllers\AdminBookController::class, 'create'])->name('books.upload');
    Route::get('books/{book}/view-file', [App\Http\Controllers\AdminBookController::class, 'viewFile'])->name('books.view_file');
    Route::resource('books', App\Http\Controllers\AdminBookController::class);
    Route::resource('categories', App\Http\Controllers\AdminCategoryController::class);
    Route::post('categories/reorder', [App\Http\Controllers\AdminCategoryController::class, 'reorder'])->name('categories.reorder');
    Route::get('/feedbacks', [App\Http\Controllers\AdminDashboardController::class, 'feedbacks'])->name('feedbacks');

    Route::post('books/{book}/submit', [App\Http\Controllers\AdminBookController::class, 'submit'])->name('books.submit');
    Route::post('books/{book}/publish', [App\Http\Controllers\AdminBookController::class, 'publish'])->name('books.publish');
    Route::post('books/{book}/unpublish', [App\Http\Controllers\AdminBookController::class, 'unpublish'])->name('books.unpublish');
    Route::get('diagnostics', [App\Http\Controllers\AdminBookController::class, 'diagnostics'])->name('diagnostics');
    Route::post('diagnostics/fix', [App\Http\Controllers\AdminBookController::class, 'fixPermissions'])->name('diagnostics.fix');
});
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:5,1');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/register', [App\Http\Controllers\Auth\RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [App\Http\Controllers\Auth\RegisterController::class, 'register']);

Route::get('/verify-otp', [App\Http\Controllers\Auth\OtpController::class, 'showVerifyForm'])->name('otp.verify');
Route::post('/verify-otp', [App\Http\Controllers\Auth\OtpController::class, 'verify'])->name('otp.verify.submit')->middleware('throttle:5,1');
Route::post('/resend-otp', [App\Http\Controllers\Auth\OtpController::class, 'resend'])->name('otp.resend')->middleware('throttle:5,1');


// Language Switch
Route::get('lang/{locale}', [App\Http\Controllers\LanguageController::class, 'switch'])->name('lang.switch');

// Landing Page
Route::get('/', function () {
    $recentBooks = \App\Models\Book::where('publish_status', 'PUBLISHED')
        ->with('category')
        ->latest()
        ->take(6)
        ->get();
    $publishedBooksCount = \App\Models\Book::where('publish_status', 'PUBLISHED')->count();
    $categoriesCount = \App\Models\Category::where('is_active', true)->count();
    $authorsCount = \App\Models\Book::where('publish_status', 'PUBLISHED')
        ->whereNotNull('author')
        ->where('author', '!=', '')
        ->distinct('author')
        ->count('author');
    $popularCategories = \App\Models\Category::where('is_active', true)
        ->withCount(['books' => function ($query) {
            $query->where('publish_status', 'PUBLISHED');
        }])
        ->having('books_count', '>', 0)
        ->orderByDesc('books_count')
        ->take(5)
        ->get();

    return view('landing', compact(
        'recentBooks',
        'publishedBooksCount',
        'categoriesCount',
        'authorsCount',
        'popularCategories'
    ));
})->name('home');
Route::get('/captcha/refresh-questions', [App\Http\Controllers\Auth\RegisterController::class, 'refreshQuestions'])->name('captcha.refresh_questions');
Route::get('/login/captcha/refresh', [App\Http\Controllers\Auth\LoginController::class, 'refreshQuestions'])->name('login.captcha.refresh');

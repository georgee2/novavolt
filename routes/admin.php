<?php

use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CertificationController;
use App\Http\Controllers\Admin\ContactMessageController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\HomepageController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\SeoController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin Dashboard Routes
|--------------------------------------------------------------------------
| All admin routes are prefixed with /admin and protected by:
|   - auth middleware (must be logged in)
|   - EnsureIsAdmin middleware (must have an admin role)
|
| The admin auth routes (login/logout/password-reset) are handled
| by the default Breeze routes in auth.php with custom redirects.
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->middleware(['auth', 'verified', 'ensure.is.admin'])->group(function () {

    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Projects
    Route::resource('projects', ProjectController::class);
    Route::post('projects/{project}/gallery', [ProjectController::class, 'uploadGallery'])->name('projects.gallery.upload');
    Route::delete('projects/{project}/gallery/{media}', [ProjectController::class, 'deleteGalleryItem'])->name('projects.gallery.delete');
    Route::post('projects/{project}/gallery/reorder', [ProjectController::class, 'reorderGallery'])->name('projects.gallery.reorder');

    // Categories
    Route::resource('categories', CategoryController::class);

    // Services
    Route::resource('services', ServiceController::class);
    Route::post('services/reorder', [ServiceController::class, 'reorder'])->name('services.reorder');

    // Certifications
    Route::resource('certifications', CertificationController::class);

    // Contact Messages
    Route::resource('messages', ContactMessageController::class)->only(['index', 'show', 'destroy']);
    Route::patch('messages/{message}/status', [ContactMessageController::class, 'updateStatus'])->name('messages.status');

    // Media Library
    Route::get('media', [MediaController::class, 'index'])->name('media.index');
    Route::post('media', [MediaController::class, 'store'])->name('media.store');
    Route::delete('media/{media}', [MediaController::class, 'destroy'])->name('media.destroy');

    // Company Settings
    Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
    Route::put('settings', [SettingController::class, 'update'])->name('settings.update');

    // Homepage Content
    Route::get('homepage', [HomepageController::class, 'index'])->name('homepage.index');
    Route::put('homepage', [HomepageController::class, 'update'])->name('homepage.update');

    // SEO Settings
    Route::get('seo', [SeoController::class, 'index'])->name('seo.index');
    Route::put('seo/{pageKey}', [SeoController::class, 'update'])->name('seo.update');

    // User Management (Super Admin only)
    Route::resource('users', UserController::class)->middleware('role:super-admin');

    // Activity Log (read-only)
    Route::get('activity', [ActivityLogController::class, 'index'])->name('activity.index');
});

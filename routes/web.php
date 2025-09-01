<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PublicArticleController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/artikel', [PublicArticleController::class, 'index'])->name('artikel.index');
Route::get('/artikel/{article:slug}', [PublicArticleController::class, 'show'])->name('artikel.show');

// Authentication routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

// Logout sebaiknya POST + auth (hindari GET)
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Protected routes with dashboard prefix and proper naming
Route::middleware('auth')->prefix('dashboard')->name('dashboard.')->group(function () {
    // Dashboard main page - PERBAIKAN: ganti dari '/dashboard' ke '/'
    Route::get('/', [DashboardController::class, 'index'])->name('index');

    // Articles management - PERBAIKAN: sudah ada prefix 'dashboard.' di group
    Route::resource('articles', ArticleController::class);

    // Additional article routes - PERBAIKAN: sudah ada prefix 'dashboard.' di group
    Route::post('articles/{article}/toggle-status', [ArticleController::class, 'toggleStatus'])->name('articles.toggle-status');
    Route::post('articles/bulk-action', [ArticleController::class, 'bulkAction'])->name('articles.bulk-action');
    Route::post('articles/upload-image', [ArticleController::class, 'uploadImage'])->name('articles.upload-image');
});

// Fallback route for SPA-like behavior
// Route::fallback(function () {
//     return redirect('/');
// });

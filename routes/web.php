<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController as PublicProfileController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', HomeController::class)->name('home');
Route::get('/profile', [PublicProfileController::class, 'index'])->name('profile');
Route::get('/schedule', [ScheduleController::class, 'index'])->name('schedule');
Route::get('/news', [ArticleController::class, 'index'])->name('articles.index');
Route::get('/news/{slug}', [ArticleController::class, 'show'])->name('articles.show');
Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery');
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');
Route::get('/donation', [DonationController::class, 'index'])->name('donation');
Route::post('/donation', [DonationController::class, 'store'])->name('donation.store');

// Google OAuth
Route::get('/auth/google', [AuthController::class, 'redirectToGoogle'])->name('google.login');
Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback']);

// Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth'])->name('dashboard');

// Admin routes
Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/articles', [AdminController::class, 'articles'])->name('articles');
    Route::get('/articles/create', [AdminController::class, 'articlesCreate'])->name('articles.create');
    Route::post('/articles', [AdminController::class, 'articlesStore'])->name('articles.store');
    Route::get('/articles/{article}/edit', [AdminController::class, 'articlesEdit'])->name('articles.edit');
    Route::put('/articles/{article}', [AdminController::class, 'articlesUpdate'])->name('articles.update');
    Route::delete('/articles/{article}', [AdminController::class, 'articlesDestroy'])->name('articles.destroy');
    
    Route::get('/schedules', [AdminController::class, 'schedules'])->name('schedules');
    Route::get('/schedules/create', [AdminController::class, 'schedulesCreate'])->name('schedules.create');
    Route::post('/schedules', [AdminController::class, 'schedulesStore'])->name('schedules.store');
    Route::get('/schedules/{schedule}/edit', [AdminController::class, 'schedulesEdit'])->name('schedules.edit');
    Route::put('/schedules/{schedule}', [AdminController::class, 'schedulesUpdate'])->name('schedules.update');
    Route::delete('/schedules/{schedule}', [AdminController::class, 'schedulesDestroy'])->name('schedules.destroy');
    
    Route::get('/donations', [AdminController::class, 'donations'])->name('donations');
    Route::post('/donations/{donation}/verify', [AdminController::class, 'donationsVerify'])->name('donations.verify');
    Route::post('/donations/{donation}/reject', [AdminController::class, 'donationsReject'])->name('donations.reject');
    
    Route::get('/contacts', [AdminController::class, 'contacts'])->name('contacts');
    Route::get('/contacts/{contact}', [AdminController::class, 'contactsShow'])->name('contacts.show');
    
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::put('/users/{user}/role', [AdminController::class, 'usersUpdateRole'])->name('users.updateRole');
    
    Route::get('/settings', [AdminController::class, 'settings'])->name('settings');
    Route::put('/settings', [AdminController::class, 'settingsUpdate'])->name('settings.update');
    
    Route::get('/pages', [AdminController::class, 'pages'])->name('pages');
    Route::get('/pages/create', [AdminController::class, 'pagesCreate'])->name('pages.create');
    Route::post('/pages', [AdminController::class, 'pagesStore'])->name('pages.store');
    Route::get('/pages/{page}/edit', [AdminController::class, 'pagesEdit'])->name('pages.edit');
    Route::put('/pages/{page}', [AdminController::class, 'pagesUpdate'])->name('pages.update');
    Route::delete('/pages/{page}', [AdminController::class, 'pagesDestroy'])->name('pages.destroy');
    
    Route::get('/categories', [AdminController::class, 'categories'])->name('categories');
    Route::post('/categories', [AdminController::class, 'categoriesStore'])->name('categories.store');
    Route::delete('/categories/{category}', [AdminController::class, 'categoriesDestroy'])->name('categories.destroy');
});

// Breeze profile routes (kept for compatibility)
Route::middleware('auth')->group(function () {
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

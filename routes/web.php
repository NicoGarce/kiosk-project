<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('StudentKiosk');
})->name('home');

// Admin panel route (visit /admin). Require authentication. Redirect to faqs management.
Route::get('/admin', function () {
    return redirect()->route('admin.faqs');
})->middleware(['auth'])->name('admin');

// Admin sub-pages
Route::middleware(['auth'])->prefix('admin')->group(function () {
    Route::get('faqs', function () {
        return Inertia::render('admin/Faqs');
    })->name('admin.faqs');
    Route::get('documents', function () {
        return Inertia::render('admin/Documents');
    })->name('admin.documents');
    Route::get('accounts', function () {
        return Inertia::render('admin/Accounts');
    })->name('admin.accounts');
    Route::get('settings', function () {
        return Inertia::render('admin/Settings');
    })->name('admin.settings');
    Route::get('ai', function () {
        return Inertia::render('admin/Ai');
    })->name('admin.ai');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', function () {
        return Inertia::render('Dashboard');
    })->name('dashboard');
});

require __DIR__.'/settings.php';
// Ensure API routes are available under /api — included here because RouteServiceProvider
// is not present in this project skeleton. This wraps routes/api.php with the
// expected '/api' prefix so client requests to /api/* work.
Route::prefix('api')->group(function () {
    require __DIR__.'/api.php';
});

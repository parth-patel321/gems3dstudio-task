<?php

use App\Http\Controllers\Admin\ModerationController as AdminModerationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Provider\ListingController as ProviderListingController;
use App\Http\Controllers\Public\EnquiryController;
use App\Http\Controllers\Public\ListingController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check() ? redirect()->route('dashboard') : view('welcome');
});

// Public listings
Route::get('/listings', [ListingController::class, 'index'])->name('listings.index');
Route::get('/listings/{listing:slug}', [ListingController::class, 'show'])->name('listings.show');
Route::post('/listings/{listing:slug}/enquiries', [EnquiryController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('enquiries.store');

// Logout
Route::post('/logout', function () {
    auth()->logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/');
})->middleware('auth')->name('logout');

// Provider dashboard
Route::middleware('auth')->prefix('provider')->name('provider.')->group(function () {
    Route::resource('listings', ProviderListingController::class)->except(['destroy']);
    Route::post('listings/{listing}/submit', [ProviderListingController::class, 'submit'])->name('listings.submit');
    Route::post('listings/{listing}/resubmit', [ProviderListingController::class, 'resubmit'])->name('listings.resubmit');
});

// Admin moderation
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/moderation', [AdminModerationController::class, 'index'])->name('moderation.index');
    Route::post('/moderation/{listing}/approve', [AdminModerationController::class, 'approve'])->name('moderation.approve');
    Route::post('/moderation/{listing}/reject', [AdminModerationController::class, 'reject'])->name('moderation.reject');
    Route::post('/moderation/{listing}/suspend', [AdminModerationController::class, 'suspend'])->name('moderation.suspend');
    Route::post('/moderation/{listing}/unsuspend', [AdminModerationController::class, 'unsuspend'])->name('moderation.unsuspend');
});

// Dashboard & Profile (Breeze)
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

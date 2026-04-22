<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\BiographyController;
use App\Http\Controllers\Admin\MusicController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\AchievementController;
use App\Http\Controllers\Admin\SocialLinkController;
use App\Http\Controllers\Admin\BookingController;
use App\Http\Controllers\Admin\SettingsController;

// ─── SITE PUBLIC ────────────────────────────────────────────────────────────
Route::get('/', [PublicController::class, 'index'])->name('home');
Route::post('/booking', [PublicController::class, 'booking'])->name('booking.store');

// ─── ADMIN AUTH ──────────────────────────────────────────────────────────────
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Routes protégées (middleware auth)
    Route::middleware('auth')->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Biographie
        Route::get('/biography', [BiographyController::class, 'edit'])->name('biography.edit');
        Route::put('/biography', [BiographyController::class, 'update'])->name('biography.update');

        // Musique
        Route::resource('music', MusicController::class);

        // Galerie
        Route::resource('gallery', GalleryController::class);

        // Réalisations
        Route::resource('achievements', AchievementController::class);

        // Réseaux sociaux
        Route::resource('social-links', SocialLinkController::class);

        // Demandes de réservation
        Route::get('/bookings', [BookingController::class, 'index'])->name('bookings.index');
        Route::get('/bookings/{booking}', [BookingController::class, 'show'])->name('bookings.show');
        Route::patch('/bookings/{booking}/status', [BookingController::class, 'updateStatus'])->name('bookings.status');
        Route::delete('/bookings/{booking}', [BookingController::class, 'destroy'])->name('bookings.destroy');

        // Paramètres généraux
        Route::get('/settings', [SettingsController::class, 'edit'])->name('settings.edit');
        Route::put('/settings', [SettingsController::class, 'update'])->name('settings.update');
    });
});

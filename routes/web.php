<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Auth\SocialAuthController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Operator\OperatorHasilUjiController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\User\UserDashboardController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ==================== PUBLIC ROUTES ====================
Route::get('/', function () {
    return view('welcome');
})->name('home');

// ==================== GOOGLE AUTH ROUTES ====================
Route::prefix('auth')->name('auth.')->group(function () {
    Route::get('/google', [SocialAuthController::class, 'redirectToGoogle'])->name('google');
    Route::get('/google/callback', [SocialAuthController::class, 'handleGoogleCallback'])->name('google.callback');
});

// ==================== AUTHENTICATED ROUTES ====================
Route::middleware(['auth'])->group(function () {

    // Profile Routes
    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/', [ProfileController::class, 'edit'])->name('edit');
        Route::patch('/', [ProfileController::class, 'update'])->name('update');
        Route::delete('/', [ProfileController::class, 'destroy'])->name('destroy');
    });

    // USER ROUTES
    Route::middleware(['role:user'])->prefix('user')->name('user.')->group(function () {
        Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');
    });

    // OPERATOR ROUTES
    Route::middleware(['role:operator'])->prefix('operator')->name('operator.')->group(function () {
        Route::get('/dashboard', [OperatorHasilUjiController::class, 'dashboard'])->name('dashboard');
        Route::get('/antrian', [OperatorHasilUjiController::class, 'antrian'])->name('antrian');
        Route::get('/laporan', [OperatorHasilUjiController::class, 'laporan'])->name('laporan');

        Route::prefix('uji')->name('uji.')->group(function () {
            Route::get('/scan', [OperatorHasilUjiController::class, 'scanIndex'])->name('scan');
            Route::post('/scan/proses', [OperatorHasilUjiController::class, 'prosesOcr'])->name('scan.proses');
            Route::get('/hasil/{pendaftaran}/create', [OperatorHasilUjiController::class, 'create'])->name('hasil.create');
            Route::post('/hasil/{pendaftaran}', [OperatorHasilUjiController::class, 'store'])->name('hasil.store');
            Route::get('/hasil/{id}', [OperatorHasilUjiController::class, 'show'])->name('hasil.show');
        });
    });

    // ADMIN ROUTES
    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('/laporan/harian', [AdminDashboardController::class, 'laporanHarian'])->name('laporan.harian');
        Route::get('/laporan/bulanan', [AdminDashboardController::class, 'laporanBulanan'])->name('laporan.bulanan');
    });

    // ❌ HAPUS BARIS INI — sudah ada di auth.php
    // Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    Route::get('/test-ocr', function () {
        try {
            $version = shell_exec('"C:\\Program Files\\Tesseract-OCR\\tesseract.exe" --version');
            return response($version);
        } catch (\Exception $e) {
            return response('Error: ' . $e->getMessage());
        }
    });
});

require __DIR__ . '/auth.php';

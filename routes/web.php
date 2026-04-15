<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Auth\SocialAuthController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\User\UserDashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Operator\OperatorDashboardController;
use App\Http\Controllers\Operator\OperatorUjiController;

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

    // ==================== USER ROUTES ====================
    Route::middleware(['role:user'])->prefix('user')->name('user.')->group(function () {
        Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');
    });

    // ==================== OPERATOR ROUTES ====================
    // ==================== OPERATOR ROUTES ====================
    Route::middleware(['role:operator'])->prefix('operator')->name('operator.')->group(function () {
        // Dashboard & Antrian
        Route::get('/dashboard', [App\Http\Controllers\Operator\OperatorDashboardController::class, 'dashboard'])->name('dashboard');
        Route::get('/antrian', [App\Http\Controllers\Operator\OperatorDashboardController::class, 'antrian'])->name('antrian');
        Route::get('/laporan', [App\Http\Controllers\Operator\OperatorDashboardController::class, 'laporan'])->name('laporan');

        // Proses Uji & OCR
        Route::prefix('uji')->name('uji.')->group(function () {
            Route::get('/scan', [App\Http\Controllers\Operator\OperatorUjiController::class, 'scanIndex'])->name('scan');
            Route::post('/scan/proses', [App\Http\Controllers\Operator\OperatorUjiController::class, 'prosesOcr'])->name('scan.proses');
            Route::get('/hasil/{pendaftaran}/create', [App\Http\Controllers\Operator\OperatorUjiController::class, 'create'])->name('hasil.create');
            Route::post('/hasil/{pendaftaran}', [App\Http\Controllers\Operator\OperatorUjiController::class, 'store'])->name('hasil.store');
            Route::get('/hasil/{id}', [App\Http\Controllers\Operator\OperatorUjiController::class, 'show'])->name('hasil.show');
        });
    });

    // ==================== ADMIN ROUTES ====================
    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('/laporan/harian', [AdminDashboardController::class, 'laporanHarian'])->name('laporan.harian');
        Route::get('/laporan/bulanan', [AdminDashboardController::class, 'laporanBulanan'])->name('laporan.bulanan');
    });

    // ==================== TEST OCR ROUTE ====================
    Route::get('/test-ocr', function () {
        try {
            $version = shell_exec('"C:\\Program Files\\Tesseract-OCR\\tesseract.exe" --version');
            return response($version);
        } catch (\Exception $e) {
            return response('Error: ' . $e->getMessage());
        }
    });
});

// ==================== INCLUDE AUTH ROUTES (LOGIN, REGISTER, LOGOUT, ETC) ====================
require __DIR__ . '/auth.php';

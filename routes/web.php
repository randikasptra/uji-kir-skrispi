<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Auth\SocialAuthController;
use App\Http\Controllers\User\UserDashboardController;
use App\Http\Controllers\User\PendaftaranController;
use App\Http\Controllers\User\KendaraanController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Operator\OperatorDashboardController;
use App\Http\Controllers\Operator\OperatorUjiController;
use App\Http\Controllers\Operator\ScanPlatController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminPendaftaranController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\AdminKendaraanController;
use App\Http\Controllers\Admin\AdminMasterPengujianController;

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

        Route::resource('kendaraan', KendaraanController::class);

        Route::prefix('pendaftaran')->name('pendaftaran.')->group(function () {
            Route::get('/',                    [PendaftaranController::class, 'index'])->name('index');
            Route::get('/create',              [PendaftaranController::class, 'create'])->name('create');
            Route::get('/{kendaraan_id}/form', [PendaftaranController::class, 'form'])->name('form');
            Route::post('/',                   [PendaftaranController::class, 'store'])->name('store');
            Route::get('/{id}',                [PendaftaranController::class, 'show'])->name('show');
        });
    });
    // ==================== OPERATOR ROUTES ====================
    // routes/web.php
    Route::middleware(['role:operator'])->prefix('operator')->name('operator.')->group(function () {

        Route::get('/dashboard', [OperatorDashboardController::class, 'dashboard'])->name('dashboard');
        Route::get('/antrian',   [OperatorDashboardController::class, 'antrian'])->name('antrian');
        Route::get('/laporan',   [OperatorDashboardController::class, 'laporan'])->name('laporan');

        // ⬇️ Scan Plat - pakai ScanPlatController
        Route::get('/scan-plat',       [ScanPlatController::class, 'index'])->name('scan-plat.index');
        Route::post('/scan-plat/ocr',  [ScanPlatController::class, 'ocr'])->name('scan-plat.ocr');
        Route::post('/scan-plat/cari', [ScanPlatController::class, 'cari'])->name('scan-plat.cari');

        Route::prefix('uji')->name('uji.')->group(function () {
            Route::get('/{pendaftaran}/create', [OperatorUjiController::class, 'create'])->name('create');
            Route::post('/{pendaftaran}',       [OperatorUjiController::class, 'store'])->name('store');
            Route::get('/hasil/{id}',           [OperatorUjiController::class, 'show'])->name('show');
        });
    });

    // ==================== Admin ROUTES ====================
    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {

        // Dashboard
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        // Pendaftaran — fitur utama admin
        Route::prefix('pendaftaran')->name('pendaftaran.')->group(function () {
            Route::get('/',                  [AdminPendaftaranController::class, 'index'])->name('index');

            Route::get('/offline/create',    [AdminPendaftaranController::class, 'createOffline'])->name('offline.create');
            Route::post('/offline',          [AdminPendaftaranController::class, 'storeOffline'])->name('offline.store');

            // ⬇️ Tambahkan ini
            Route::get('/search-plat',       [AdminPendaftaranController::class, 'searchPlat'])->name('search-plat');

            Route::get('/{id}',              [AdminPendaftaranController::class, 'show'])->name('show');
            Route::post('/{id}/approve',     [AdminPendaftaranController::class, 'approve'])->name('approve');
            Route::post('/{id}/tolak',       [AdminPendaftaranController::class, 'tolak'])->name('tolak');
        });

        // User management
        Route::prefix('users')->name('users.')->group(function () {
            Route::get('/',          [AdminUserController::class, 'index'])->name('index');
            Route::get('/{id}',      [AdminUserController::class, 'show'])->name('show');
            Route::patch('/{id}/role', [AdminUserController::class, 'updateRole'])->name('updateRole');
        });

        // Kendaraan
        Route::get('/kendaraan',     [AdminKendaraanController::class, 'index'])->name('kendaraan.index');
        Route::get('/kendaraan/{id}', [AdminKendaraanController::class, 'show'])->name('kendaraan.show');

        // Master Pengujian
        Route::resource('master-pengujian', AdminMasterPengujianController::class);

        // Laporan
        Route::get('/laporan/harian',  [AdminDashboardController::class, 'laporanHarian'])->name('laporan.harian');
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

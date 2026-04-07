<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\SocialAuthController;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/auth/google', [SocialAuthController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('/auth/google/callback', [SocialAuthController::class, 'handleGoogleCallback']);



use App\Http\Controllers\Operator\HasilUjiController;

Route::middleware(['auth'])->prefix('operator')->group(function () {
    Route::get('/dashboard', fn() => view('pages.operator.dashboard'))->name('operator.dashboard');

    // Alur uji KIR
    Route::get('/scan', [HasilUjiController::class, 'scanIndex'])->name('operator.scan');
    Route::post('/scan/proses', [HasilUjiController::class, 'prosesOcr'])->name('operator.scan.proses');
    Route::get('/hasil-uji/{pendaftaran}/create', [HasilUjiController::class, 'create'])->name('operator.hasil-uji.create');
    Route::post('/hasil-uji/{pendaftaran}', [HasilUjiController::class, 'store'])->name('operator.hasil-uji.store');
});

// USER
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        return view('pages.user.dashboard');
    })->name('user.dashboard');
});

// ADMIN
Route::middleware(['auth'])->prefix('admin')->group(function () {
    Route::get('/dashboard', function () {
        return view('pages.admin.dashboard');
    })->name('admin.dashboard');
});

// OPERATOR
Route::middleware(['auth'])->prefix('operator')->group(function () {
    Route::get('/dashboard', function () {
        return view('pages.operator.dashboard');
    })->name('operator.dashboard');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';

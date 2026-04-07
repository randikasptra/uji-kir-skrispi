<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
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

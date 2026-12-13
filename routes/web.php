<?php
// [FILE DIUBAH] routes/web.php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SubjectController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard', [DashboardController::class, 'index']);
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/materials/live-search', [MaterialController::class, 'liveSearch'])
        ->name('materials.live-search');
    Route::get('/materials/{material}/download', [MaterialController::class, 'download'])
        ->name('materials.download');
    Route::resource('materials', MaterialController::class);

    Route::middleware('role:admin')->group(function () {
        Route::resource('subjects', SubjectController::class)->except(['show']);
        Route::resource('categories', CategoryController::class)->except(['show']);
    });

    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/pdf', [ReportController::class, 'exportPdf'])->name('reports.pdf');

    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
});
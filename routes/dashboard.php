<?php

use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

// Peran 6 (Farrel): Modul Dashboard & Laporan
Route::middleware(['auth', 'role:owner'])->group(function () {
    Route::get('/owner/dashboard', [DashboardController::class, 'owner'])
        ->name('dashboard.owner');
});

Route::middleware(['auth', 'role:desainer'])->group(function () {
    Route::get('/desainer/dashboard', [DashboardController::class, 'desainer'])
        ->name('dashboard.desainer');
});
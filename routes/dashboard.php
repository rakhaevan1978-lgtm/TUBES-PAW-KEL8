<?php

use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

// Peran 6 (Farrel): Modul Dashboard & Laporan
Route::middleware(['auth', 'role:owner'])->group(function () {
    Route::get('/owner/dashboard', [DashboardController::class, 'owner'])
        ->name('dashboard.owner');
    Route::get('/owner/laporan', [DashboardController::class, 'laporan'])
        ->name('reports.index');
    Route::get('/owner/laporan/export-csv', [DashboardController::class, 'exportCsv'])
        ->name('reports.export.csv');
    Route::get('/owner/laporan/export-pdf', [DashboardController::class, 'exportPdf'])
        ->name('reports.export.pdf');
});

Route::middleware(['auth', 'role:desainer'])->group(function () {
    Route::get('/desainer/dashboard', [DashboardController::class, 'desainer'])
        ->name('dashboard.desainer');
});
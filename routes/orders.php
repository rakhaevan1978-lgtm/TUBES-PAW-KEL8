<?php

use App\Http\Controllers\ServiceController;
use Illuminate\Support\Facades\Route;

// Peran 2 (Raditya): Data Master Layanan (Khusus Owner) — KF-03
Route::middleware(['auth', 'role:owner'])->prefix('owner')->group(function () {
    Route::resource('services', ServiceController::class)->except(['show']);
    Route::patch('services/{service}/toggle-status', [ServiceController::class, 'toggleStatus'])
        ->name('services.toggle-status');
});
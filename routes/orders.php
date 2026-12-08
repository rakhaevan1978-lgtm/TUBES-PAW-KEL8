<?php

use App\Http\Controllers\ClientController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\PublicOrderController;
use Illuminate\Support\Facades\Route;

Route::get('/order', [PublicOrderController::class, 'create'])->name('public.order');
Route::post('/order', [PublicOrderController::class, 'store'])->name('public.order.store');

// Peran 2 (Raditya): Data Master & Order (Khusus Owner) — KF-03, KF-04, KF-05
Route::middleware(['auth', 'role:owner'])->prefix('owner')->group(function () {
    Route::resource('orders', OrderController::class);
    Route::resource('clients', ClientController::class);
    Route::resource('services', ServiceController::class)->except(['show']);
    Route::patch('services/{service}/toggle-status', [ServiceController::class, 'toggleStatus'])
        ->name('services.toggle-status');
});
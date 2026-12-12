<?php

use App\Http\Controllers\PembayaranController;
use Illuminate\Support\Facades\Route;

// Peran 4 (Mangaraja): Pembayaran & Perhitungan. Nama route pakai 'payments.*'
// supaya menu "Pembayaran" di layouts/app.blade.php tetap menyala.
Route::middleware(['auth', 'role:owner'])->prefix('owner/pembayaran')->name('payments.')->group(function () {
    Route::get('/', [PembayaranController::class, 'index'])->name('index');
    Route::get('/create', [PembayaranController::class, 'create'])->name('create');
    Route::post('/', [PembayaranController::class, 'store'])->name('store');
    Route::get('/rekap', [PembayaranController::class, 'rekap'])->name('rekap');
    Route::get('/{pembayaran}', [PembayaranController::class, 'show'])->name('show');
    Route::post('/{pembayaran}/verifikasi', [PembayaranController::class, 'verifikasi'])->name('verifikasi');
    Route::delete('/{pembayaran}', [PembayaranController::class, 'destroy'])->name('destroy');
});

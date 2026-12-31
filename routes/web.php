<?php

use App\Http\Controllers\AssignmentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PublicTrackController;
use App\Http\Controllers\RevisiController;
use App\Http\Controllers\DesainerTaskController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Halaman Utama Publik (Hero + Portofolio + About Us + Testimoni)
Route::get('/', function () {
    $clientReviews = \Illuminate\Support\Facades\Schema::hasTable('ulasan')
        ? \App\Models\Ulasan::with('order.layanan')
            ->latest()
            ->take(12)
            ->get()
            ->map(function (\App\Models\Ulasan $u, int $index) {
                $accents = [
                    'from-[#1d8ff2] to-[#0b3ea8]',
                    'from-[#38bdf8] to-[#1256d6]',
                    'from-[#2563eb] to-[#0ea5e9]',
                ];

                return [
                    'initials' => $u->initials,
                    'quote' => $u->komentar,
                    'client' => mb_strtoupper($u->nama_klien),
                    'role' => mb_strtoupper($u->peran_label ?: ('KLIEN · ' . ($u->order?->layanan?->nama_layanan ?? 'ENVY STUDIO'))),
                    'rating' => number_format((float) $u->rating, 1),
                    'accent' => $accents[$index % count($accents)],
                ];
            })
            ->values()
            ->all()
        : [];

    return view('home', compact('clientReviews'));
})->name('home');

// Halaman Publik Klien (Tanpa Login) — Wadah Peran 2 (Raditya) & Peran 5 (Toha)
Route::get('/track', [PublicTrackController::class, 'index'])->name('public.track');
Route::post('/track', [PublicTrackController::class, 'search'])->name('public.track.search');
Route::post('/track/{kode_order}/revisi', [PublicTrackController::class, 'storeRevisi'])->name('public.track.revisi');
Route::post('/track/{kode_order}/ulasan', [PublicTrackController::class, 'storeUlasan'])->name('public.track.ulasan');

// Autentikasi (Peran 1 - Evan: KF-01)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Area Khusus Owner (KF-02)
Route::middleware(['auth', 'role:owner'])->group(function () {
    // Peran 6 (Farrel): Dashboard & Laporan Bulanan

    // Peran 2 (Raditya): Data Master & Order

    // Peran 3 (Rasya): Status, Tahap & Penugasan
    Route::get('/owner/penugasan', [AssignmentController::class, 'index'])->name('assignments.index');
    Route::patch('/owner/penugasan/{order}/assign', [AssignmentController::class, 'assign'])->name('assignments.assign');
    Route::patch('/owner/penugasan/{order}/status', [AssignmentController::class, 'updateStatus'])->name('assignments.status');

    // Peran 4 (Mangaraja): Pembayaran & Perhitungan
    
    // Peran 5 (Toha): Revisi Klien (Wadah Owner)
    Route::get('/owner/revisi', [RevisiController::class, 'ownerIndex'])->name('owner.revisions');
    Route::patch('/owner/revisi/{revisi}', [RevisiController::class, 'ownerUpdate'])->name('owner.revisions.update');

    // Peran 1 (Evan): CRUD Pengguna & Desainer
    Route::resource('users', UserController::class)->except(['show']);
    Route::patch('/users/{user}/toggle-status', [UserController::class, 'toggleStatus'])
        ->name('users.toggle-status');
});

// Area Khusus Desainer (KF-02)
Route::middleware(['auth', 'role:desainer'])->group(function () {
    // Peran 6 (Farrel): Dashboard Desainer (Wadah)
    
    // Peran 3 (Rasya): Tugas Saya
    Route::get('/desainer/tugas', [DesainerTaskController::class, 'index'])->name('desainer.tasks');
    Route::patch('/desainer/tugas/{order}/progres', [DesainerTaskController::class, 'updateProgress'])->name('desainer.tasks.progress');

    // Peran 5 (Toha): Revisi Klien (Wadah)
    Route::get('/desainer/revisi', [RevisiController::class, 'desainerIndex'])->name('desainer.revisions');
    Route::patch('/desainer/revisi/{revisi}/baca', [RevisiController::class, 'markAsRead'])->name('desainer.revisions.read');
});

require __DIR__.'/payments.php';
require __DIR__.'/dashboard.php';
require __DIR__.'/orders.php';
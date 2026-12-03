<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\Pembayaran;
use Illuminate\Database\Seeder;

// Jalankan: php artisan db:seed --class=PembayaranSeeder
class PembayaranSeeder extends Seeder
{
    public function run(): void
    {
        $orders = Order::orderBy('id')->take(6)->get();
        if ($orders->isEmpty()) {
            $this->command->warn('Belum ada data order. PembayaranSeeder dilewati.');
            return;
        }

        // status, pengecualian, persen dari harga, metode, bukti
        $contoh = [
            ['menunggu_verifikasi', false, 1.0, 'ewallet', 'Menunggu cek mutasi'],
            ['lunas', false, 1.0, 'qris', 'Bukti QRIS diterima'],
            ['ditahan', false, 0.5, 'transfer', 'Nominal baru separuh'],
            ['belum_bayar', true, 0.0, null, null],
            ['lunas', true, 0.4, 'transfer', 'Pelunasan sebagian'],
            ['lunas', false, 1.0, 'transfer', 'Transfer bank'],
        ];

        foreach ($orders as $i => $o) {
            [$status, $pengecualian, $persen, $metode, $bukti] = $contoh[$i];
            $harga = (float) ($o->harga_final ?? $o->harga_standar ?? 100000);

            Pembayaran::updateOrCreate(
                ['order_id' => $o->id, 'status' => $status],
                [
                    'nominal_diterima' => round($harga * $persen),
                    'tanggal_bayar' => $persen > 0 ? now()->subDays(6 - $i)->toDateString() : null,
                    'metode' => $metode,
                    'is_pengecualian' => $pengecualian,
                    'alasan_pengecualian' => $pengecualian ? 'Klien langganan' : null,
                    'bukti_catatan' => $bukti,
                ]
            );
        }
    }
}

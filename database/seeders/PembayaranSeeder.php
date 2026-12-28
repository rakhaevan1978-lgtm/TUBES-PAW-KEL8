<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\Pembayaran;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class PembayaranSeeder extends Seeder
{
    public function run(): void
    {
        $orders = Order::orderBy('id')->get();
        if ($orders->isEmpty()) {
            $this->command->warn('Belum ada data order. PembayaranSeeder dilewati.');
            return;
        }

        $owner = User::where('role', User::ROLE_OWNER)->first();
        $now = Carbon::now('Asia/Jakarta');

        foreach ($orders as $order) {
            $harga = (float) ($order->harga_final ?? $order->harga_standar ?? 0);
            $kodeAkhir = substr($order->kode_order, -3);

            // 2 menunggu_verifikasi, 1 ditahan, 1 pengecualian (langganan) belum lunas, sisanya lunas
            if ($kodeAkhir === '001') {
                $payload = [
                    'nominal_diterima' => $harga,
                    'tanggal_bayar' => $now->toDateString(),
                    'metode' => 'qris',
                    'status' => 'menunggu_verifikasi',
                    'is_pengecualian' => false,
                    'alasan_pengecualian' => null,
                    'bukti_catatan' => 'Bukti transfer QRIS sudah diunggah klien, menunggu cek mutasi.',
                    'diverifikasi_oleh' => null,
                    'diverifikasi_pada' => null,
                ];
            } elseif ($kodeAkhir === '002') {
                $payload = [
                    'nominal_diterima' => $harga,
                    'tanggal_bayar' => $now->toDateString(),
                    'metode' => 'ewallet',
                    'status' => 'menunggu_verifikasi',
                    'is_pengecualian' => false,
                    'alasan_pengecualian' => null,
                    'bukti_catatan' => 'Pembayaran via GoPay, menunggu verifikasi owner.',
                    'diverifikasi_oleh' => null,
                    'diverifikasi_pada' => null,
                ];
            } elseif ($kodeAkhir === '003') {
                $payload = [
                    'nominal_diterima' => round($harga * 0.5),
                    'tanggal_bayar' => $now->copy()->subDays(1)->toDateString(),
                    'metode' => 'transfer',
                    'status' => 'ditahan',
                    'is_pengecualian' => false,
                    'alasan_pengecualian' => null,
                    'bukti_catatan' => 'Nominal yang masuk baru 50% (DP), belum memenuhi syarat lunas.',
                    'diverifikasi_oleh' => null,
                    'diverifikasi_pada' => null,
                ];
            } elseif ($kodeAkhir === '006') {
                $payload = [
                    'nominal_diterima' => 0,
                    'tanggal_bayar' => null,
                    'metode' => null,
                    'status' => 'belum_bayar',
                    'is_pengecualian' => true,
                    'alasan_pengecualian' => 'Klien langganan (penagihan akhir bulan)',
                    'bukti_catatan' => 'Masuk antrian dengan izin pengecualian owner.',
                    'diverifikasi_oleh' => $owner?->id,
                    'diverifikasi_pada' => $now->copy()->subDays(2),
                ];
            } else {
                $tanggalBayar = $order->created_at
                    ? $order->created_at->copy()->toDateString()
                    : $now->copy()->subDays(2)->toDateString();

                $metodeList = ['qris', 'transfer', 'ewallet'];
                $metode = $metodeList[$order->id % 3];

                $payload = [
                    'nominal_diterima' => $harga,
                    'tanggal_bayar' => $tanggalBayar,
                    'metode' => $metode,
                    'status' => 'lunas',
                    'is_pengecualian' => false,
                    'alasan_pengecualian' => null,
                    'bukti_catatan' => 'Pembayaran terverifikasi lunas.',
                    'diverifikasi_oleh' => $owner?->id,
                    'diverifikasi_pada' => $order->created_at ?? $now,
                ];
            }

            Pembayaran::updateOrCreate(
                ['order_id' => $order->id],
                $payload
            );
        }
    }
}

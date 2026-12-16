<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\Revisi;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class RevisiSeeder extends Seeder
{
    public function run(): void
    {
        $orders = Order::whereIn('status', [
            Order::STATUS_DIKERJAKAN,
            Order::STATUS_REVISI,
            Order::STATUS_SELESAI,
        ])->orderBy('id')->get();

        if ($orders->isEmpty()) {
            return;
        }

        $orderMenunggu = $orders->firstWhere('status', Order::STATUS_REVISI) ?? $orders[0];
        $orderDiterima = $orders->where('status', Order::STATUS_REVISI)->values()->get(1) ?? $orders[1] ?? $orders[0];
        $orderDitolak = $orders->firstWhere('status', Order::STATUS_DIKERJAKAN) ?? $orders[2] ?? $orders[0];
        $orderDibaca = $orders->firstWhere('status', Order::STATUS_SELESAI) ?? $orders[3] ?? $orders[0];

        $now = Carbon::now('Asia/Jakarta');

        $daftarRevisi = [
            // 1. Belum dibaca (dibaca_pada = null) & keputusan = menunggu
            [
                'order_id' => $orderMenunggu->id,
                'isi_revisi' => 'Mohon ukuran font headline diperbesar sedikit dan kontras warna neonnya dinaikkan agar terbaca di feed Instagram.',
                'tahap_saat_ini' => $orderMenunggu->tahap ?? Order::TAHAP_FINISHING,
                'jenis' => null,
                'keputusan' => 'menunggu',
                'catatan_owner' => null,
                'dibaca_pada' => null,
            ],
            // 2. Belum dibaca (dibaca_pada = null) & keputusan = diterima
            [
                'order_id' => $orderDiterima->id,
                'isi_revisi' => 'Tolong geser posisi maskot ke sebelah kanan sedikit agar tidak tertutup teks utama.',
                'tahap_saat_ini' => $orderDiterima->tahap ?? Order::TAHAP_SKETSA,
                'jenis' => 'kecil',
                'keputusan' => 'diterima',
                'catatan_owner' => 'Revisi minor disetujui, silakan langsung disesuaikan.',
                'dibaca_pada' => null,
            ],
            // 3. Sudah dibaca (dibaca_pada terisi) & keputusan = ditolak
            [
                'order_id' => $orderDitolak->id,
                'isi_revisi' => 'Apakah bisa ganti seluruh konsepnya menjadi tema pastel retro minimalis dari awal?',
                'tahap_saat_ini' => $orderDitolak->tahap ?? Order::TAHAP_FINISHING,
                'jenis' => 'perubahan_konsep',
                'keputusan' => 'ditolak',
                'catatan_owner' => 'Perubahan konsep menyeluruh di tahap finishing tidak termasuk paket revisi minor.',
                'dibaca_pada' => $now->copy()->subHours(4),
            ],
            // 4. Sudah dibaca (dibaca_pada terisi) & keputusan = diterima
            [
                'order_id' => $orderDibaca->id,
                'isi_revisi' => 'Bisa minta tambahan ekspor PNG dengan background transparan di folder Drive?',
                'tahap_saat_ini' => $orderDibaca->tahap ?? Order::TAHAP_FINAL_FILE,
                'jenis' => 'kecil',
                'keputusan' => 'diterima',
                'catatan_owner' => 'Penyesuaian minor sudah selesai dikerjakan dan diunggah ulang.',
                'dibaca_pada' => $now->copy()->subDays(2),
            ],
        ];

        foreach ($daftarRevisi as $revisi) {
            Revisi::updateOrCreate(
                [
                    'order_id' => $revisi['order_id'],
                    'keputusan' => $revisi['keputusan'],
                ],
                $revisi
            );
        }
    }
}
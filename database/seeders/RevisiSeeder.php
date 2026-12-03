<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\Revisi;
use Illuminate\Database\Seeder;

class RevisiSeeder extends Seeder
{
    public function run(): void
    {
        $orders = Order::whereIn('status', ['dikerjakan', 'revisi', 'selesai'])->get();

        if ($orders->isEmpty()) {
            $orders = Order::all();
        }

        if ($orders->isEmpty()) {
            return;
        }

        $tahapValid = ['sketsa', 'finishing', 'final_file'];

        $order1 = $orders[0];
        $order2 = $orders[1] ?? $orders[0];
        $order3 = $orders[2] ?? $orders[0];
        $order4 = $orders[3] ?? $orders[0];

        // 1. Belum dibaca (dibaca_pada = null) & keputusan = menunggu
        Revisi::create([
            'order_id' => $order1->id,
            'isi_revisi' => 'Mohon ukuran font judul diperbesar sedikit agar lebih terbaca dari jarak jauh.',
            'tahap_saat_ini' => in_array($order1->tahap, $tahapValid, true) ? $order1->tahap : 'sketsa',
            'jenis' => null,
            'keputusan' => 'menunggu',
            'catatan_owner' => null,
            'dibaca_pada' => null,
        ]);

        // 2. Belum dibaca (dibaca_pada = null) & keputusan = diterima
        Revisi::create([
            'order_id' => $order2->id,
            'isi_revisi' => 'Tolong sesuaikan warna aksen tombol menjadi biru tua sesuai palet brand kami.',
            'tahap_saat_ini' => in_array($order2->tahap, $tahapValid, true) ? $order2->tahap : 'finishing',
            'jenis' => 'kecil',
            'keputusan' => 'diterima',
            'catatan_owner' => 'Revisi minor disetujui, silakan langsung disesuaikan.',
            'dibaca_pada' => null,
        ]);

        // 3. Sudah dibaca (dibaca_pada terisi) & keputusan = ditolak
        Revisi::create([
            'order_id' => $order3->id,
            'isi_revisi' => 'Saya ingin mengganti seluruh tema desain menjadi konsep minimalis hitam putih dari awal.',
            'tahap_saat_ini' => in_array($order3->tahap, $tahapValid, true) ? $order3->tahap : 'final_file',
            'jenis' => 'perubahan_konsep',
            'keputusan' => 'ditolak',
            'catatan_owner' => 'Perubahan konsep menyeluruh di tahap final tidak termasuk paket revisi.',
            'dibaca_pada' => now()->subHours(3),
        ]);

        // 4. Tambahan data ke-4 (menunggu & belum dibaca)
        Revisi::create([
            'order_id' => $order4->id,
            'isi_revisi' => 'Pada bagian footer mohon tambahkan username Instagram resmi toko kami.',
            'tahap_saat_ini' => in_array($order4->tahap, $tahapValid, true) ? $order4->tahap : 'finishing',
            'jenis' => null,
            'keputusan' => 'menunggu',
            'catatan_owner' => null,
            'dibaca_pada' => null,
        ]);
    }
}
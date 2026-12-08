<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\Order;
use App\Models\Pembayaran;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $clients = Client::orderBy('id')->get();
        $services = Service::orderBy('id')->get();

        if ($clients->isEmpty() || $services->isEmpty()) {
            $this->command->warn('Data Client atau Service belum tersedia. OrderSeeder dilewati.');
            return;
        }

        $owner = User::where('role', User::ROLE_OWNER)->first();
        $desainers = User::where('role', User::ROLE_DESAINER)->where('is_active', true)->pluck('id')->all();
        $desainerA = $desainers[0] ?? null;
        $desainerB = $desainers[1] ?? $desainerA;

        $orders = [
            ['kode_order' => 'ORD-202612-001', 'client_idx' => 0, 'service_idx' => 0, 'desainer_id' => null, 'judul' => 'Desain Identitas Brand', 'subjudul' => 'Konsep visual untuk bisnis baru', 'warna_tema' => 'Biru dan putih', 'referensi' => 'https://www.behance.net/', 'deadline_days' => 7, 'catatan' => 'Contoh data order untuk pengujian alur awal.', 'harga_final' => null, 'status' => Order::STATUS_MENUNGGU_PEMBAYARAN, 'tahap' => null, 'link_hasil' => null, 'dibuat_oleh' => null, 'selesai_pada' => null],
            ['kode_order' => 'ORD-202612-002', 'client_idx' => 1, 'service_idx' => 1, 'desainer_id' => null, 'judul' => 'Poster Turnamen Campus Cup', 'subjudul' => 'Total Prize Pool 10 Juta', 'warna_tema' => 'Biru Cobalt & Neon Cyan', 'referensi' => 'https://www.pinterest.com/', 'deadline_days' => 5, 'catatan' => 'Sertakan slot logo sponsor di bagian bawah.', 'harga_final' => 100000, 'status' => Order::STATUS_MENUNGGU_PEMBAYARAN, 'tahap' => null, 'link_hasil' => null, 'dibuat_oleh' => null, 'selesai_pada' => null],
            ['kode_order' => 'ORD-202612-003', 'client_idx' => 2, 'service_idx' => 2, 'desainer_id' => null, 'judul' => 'Banner Grand Final Season 4', 'subjudul' => 'Live on YouTube & Twitch', 'warna_tema' => 'Hitam & Emas', 'referensi' => null, 'deadline_days' => 4, 'catatan' => 'Ukuran 1920x1080 dan 1080x1080.', 'harga_final' => 120000, 'status' => Order::STATUS_ANTRIAN, 'tahap' => null, 'link_hasil' => null, 'dibuat_oleh' => $owner?->id, 'selesai_pada' => null],
            ['kode_order' => 'ORD-202612-004', 'client_idx' => 3, 'service_idx' => 0, 'desainer_id' => $desainerA, 'judul' => 'Logo Maskot Garuda V2', 'subjudul' => 'Rebranding Tim Utama', 'warna_tema' => 'Merah Marun & Emas', 'referensi' => 'https://dribbble.com/', 'deadline_days' => 6, 'catatan' => 'Gaya agresif dan modern.', 'harga_final' => 175000, 'status' => Order::STATUS_ANTRIAN, 'tahap' => null, 'link_hasil' => null, 'dibuat_oleh' => null, 'selesai_pada' => null],
            ['kode_order' => 'ORD-202612-005', 'client_idx' => 4, 'service_idx' => 3, 'desainer_id' => $desainerA, 'judul' => 'Overlay Stream Nadia', 'subjudul' => 'Cozy Cyber Theme', 'warna_tema' => 'Ungu Pastel & Biru Elektrik', 'referensi' => null, 'deadline_days' => 5, 'catatan' => 'Butuh frame webcam 16:9 dan chat box transparan.', 'harga_final' => 200000, 'status' => Order::STATUS_DIKERJAKAN, 'tahap' => Order::TAHAP_SKETSA, 'link_hasil' => null, 'dibuat_oleh' => null, 'selesai_pada' => null],
            ['kode_order' => 'ORD-202612-006', 'client_idx' => 5, 'service_idx' => 1, 'desainer_id' => $desainerB, 'judul' => 'Poster Open Qualifier MLBB', 'subjudul' => 'Registrasi Dibuka Sekarang', 'warna_tema' => 'Biru Tua & Putih', 'referensi' => null, 'deadline_days' => 3, 'catatan' => 'Cantumkan QR pendaftaran dan kontak panitia.', 'harga_final' => 100000, 'status' => Order::STATUS_DIKERJAKAN, 'tahap' => Order::TAHAP_FINISHING, 'link_hasil' => null, 'dibuat_oleh' => $owner?->id, 'selesai_pada' => null],
            ['kode_order' => 'ORD-202612-007', 'client_idx' => 6, 'service_idx' => 5, 'desainer_id' => $desainerB, 'judul' => 'Thumbnail Road to Mythic Ep 12', 'subjudul' => 'Highlight Solo Rank', 'warna_tema' => 'Kuning Terang & Hitam', 'referensi' => null, 'deadline_days' => 2, 'catatan' => 'Teks besar dan ekspresi hero menonjol.', 'harga_final' => 65000, 'status' => Order::STATUS_DIKERJAKAN, 'tahap' => Order::TAHAP_FINAL_FILE, 'link_hasil' => null, 'dibuat_oleh' => null, 'selesai_pada' => null],
            ['kode_order' => 'ORD-202612-008', 'client_idx' => 7, 'service_idx' => 4, 'desainer_id' => $desainerA, 'judul' => 'Jersey Tim Nusantara FC', 'subjudul' => 'Home & Away Kit 2026', 'warna_tema' => 'Putih & Biru Navy', 'referensi' => 'https://www.behance.net/', 'deadline_days' => 4, 'catatan' => 'Motif batik modern tipis di bagian lengan.', 'harga_final' => 180000, 'status' => Order::STATUS_REVISI, 'tahap' => Order::TAHAP_FINISHING, 'link_hasil' => null, 'dibuat_oleh' => $owner?->id, 'selesai_pada' => null],
            ['kode_order' => 'ORD-202612-009', 'client_idx' => 0, 'service_idx' => 2, 'desainer_id' => $desainerB, 'judul' => 'Banner Booth Expo Gaming', 'subjudul' => 'Envy Partner Showcase', 'warna_tema' => 'Hitam & Biru Neon', 'referensi' => null, 'deadline_days' => 5, 'catatan' => 'Order repeat dari klien Andi Pratama.', 'harga_final' => 115000, 'status' => Order::STATUS_REVISI, 'tahap' => Order::TAHAP_SKETSA, 'link_hasil' => null, 'dibuat_oleh' => $owner?->id, 'selesai_pada' => null],
            ['kode_order' => 'ORD-202612-010', 'client_idx' => 3, 'service_idx' => 4, 'desainer_id' => $desainerA, 'judul' => 'Jersey Pro Garuda Academy', 'subjudul' => 'Official Academy Uniform', 'warna_tema' => 'Hitam & Merah', 'referensi' => null, 'deadline_days' => -2, 'catatan' => 'Sudah disetujui untuk produksi.', 'harga_final' => 180000, 'status' => Order::STATUS_SELESAI, 'tahap' => Order::TAHAP_FINAL_FILE, 'link_hasil' => 'https://drive.google.com/drive/folders/envy-sample-010', 'dibuat_oleh' => null, 'selesai_pada' => now()->subDays(1)],
            ['kode_order' => 'ORD-202612-011', 'client_idx' => 4, 'service_idx' => 5, 'desainer_id' => $desainerB, 'judul' => 'Thumbnail Valorant Ace Clutch', 'subjudul' => 'Best Moments Compilation', 'warna_tema' => 'Merah & Cyan', 'referensi' => null, 'deadline_days' => -1, 'catatan' => 'Format PNG 1280x720.', 'harga_final' => 65000, 'status' => Order::STATUS_SELESAI, 'tahap' => Order::TAHAP_FINAL_FILE, 'link_hasil' => 'https://drive.google.com/drive/folders/envy-sample-011', 'dibuat_oleh' => null, 'selesai_pada' => now()->subDays(2)],
            ['kode_order' => 'ORD-202612-012', 'client_idx' => 5, 'service_idx' => 1, 'desainer_id' => $desainerA, 'judul' => 'Poster Matchday Semifinal', 'subjudul' => 'BO5 Championship', 'warna_tema' => 'Biru & Perak', 'referensi' => null, 'deadline_days' => 2, 'catatan' => 'Gunakan foto roster kedua tim.', 'harga_final' => 100000, 'status' => Order::STATUS_DIKERJAKAN, 'tahap' => Order::TAHAP_SKETSA, 'link_hasil' => null, 'dibuat_oleh' => null, 'selesai_pada' => null],
        ];

        foreach ($orders as $item) {
            $client = $clients[$item['client_idx'] % $clients->count()];
            $service = $services[$item['service_idx'] % $services->count()];

            $order = Order::updateOrCreate(
                ['kode_order' => $item['kode_order']],
                [
                    'klien_id' => $client->id,
                    'layanan_id' => $service->id,
                    'desainer_id' => $item['desainer_id'],
                    'judul' => $item['judul'],
                    'subjudul' => $item['subjudul'],
                    'warna_tema' => $item['warna_tema'],
                    'referensi' => $item['referensi'],
                    'deadline' => now()->addDays($item['deadline_days'])->toDateString(),
                    'catatan' => $item['catatan'],
                    'harga_standar' => $service->harga_standar,
                    'harga_final' => $item['harga_final'],
                    'status' => $item['status'],
                    'tahap' => $item['tahap'],
                    'link_hasil' => $item['link_hasil'],
                    'dibuat_oleh' => $item['dibuat_oleh'],
                    'selesai_pada' => $item['selesai_pada'],
                ]
            );

            Pembayaran::firstOrCreate(
                ['order_id' => $order->id],
                [
                    'nominal_diterima' => $order->status === Order::STATUS_MENUNGGU_PEMBAYARAN ? 0 : (float) ($order->harga_final ?? $order->harga_standar ?? 0),
                    'tanggal_bayar' => $order->status === Order::STATUS_MENUNGGU_PEMBAYARAN ? null : now()->subDays(2)->toDateString(),
                    'metode' => $order->status === Order::STATUS_MENUNGGU_PEMBAYARAN ? null : 'qris',
                    'status' => $order->status === Order::STATUS_MENUNGGU_PEMBAYARAN ? 'belum_bayar' : 'lunas',
                    'is_pengecualian' => false,
                    'alasan_pengecualian' => null,
                    'bukti_catatan' => $order->status === Order::STATUS_MENUNGGU_PEMBAYARAN ? null : 'Seeder otomatis',
                ]
            );
        }
    }
}
<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\Order;
use App\Models\Pembayaran;
use App\Models\Service;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

/**
 * Seeder lokal khusus pengujian Dashboard dan Laporan (Peran 6 - Farrel).
 * Jalankan manual: php artisan db:seed --class=DashboardDemoSeeder
 * Jangan mengubah OrderSeeder / PembayaranSeeder milik rekan lain.
 */
class DashboardDemoSeeder extends Seeder
{
    public function run(): void
    {
        $clients = Client::orderBy('id')->get();
        $services = Service::orderBy('id')->get();
        $owner = User::where('role', User::ROLE_OWNER)->first();
        $ael = User::where('email', 'ael@envystudio.id')->first();
        $farhan = User::where('email', 'farhan@envystudio.id')->first();
        $rakaNonaktif = User::where('email', 'raka@envystudio.id')->first();

        if ($clients->isEmpty() || $services->isEmpty() || ! $ael || ! $farhan) {
            $this->command->warn('Jalankan UserSeeder, ClientSeeder, dan ServiceSeeder terlebih dahulu.');

            return;
        }

        $hariIni = Carbon::today('Asia/Jakarta');

        $daftarOrder = [
            // Terlambat + status dikerjakan (Ael)
            [
                'kode_order' => 'ORD-DEMO-001',
                'klien_id' => $clients[0]->id,
                'layanan_id' => $services[0]->id,
                'desainer_id' => $ael->id,
                'judul' => 'Logo Tim Garuda Esports',
                'deadline' => $hariIni->copy()->subDays(2)->toDateString(),
                'harga_final' => 250000,
                'status' => 'dikerjakan',
                'tahap' => 'finishing',
                'link_preview' => 'https://drive.google.com/drive/folders/demo-preview-garuda',
                'bayar_status' => 'lunas',
                'bayar_nominal' => 250000,
                'bayar_tanggal' => $hariIni->copy()->subDays(5)->toDateString(),
                'bayar_metode' => 'qris',
            ],
            // Terlambat + status revisi (Farhan)
            [
                'kode_order' => 'ORD-DEMO-002',
                'klien_id' => $clients->get(1)?->id ?? $clients[0]->id,
                'layanan_id' => $services->get(1)?->id ?? $services[0]->id,
                'desainer_id' => $farhan->id,
                'judul' => 'Poster Turnamen Kampus',
                'deadline' => $hariIni->copy()->subDays(1)->toDateString(),
                'harga_final' => 150000,
                'status' => 'revisi',
                'tahap' => 'sketsa',
                'link_preview' => 'https://drive.google.com/drive/folders/demo-preview-poster',
                'bayar_status' => 'lunas',
                'bayar_nominal' => 150000,
                'bayar_tanggal' => $hariIni->copy()->subDays(4)->toDateString(),
                'bayar_metode' => 'transfer',
            ],
            // Deadline hari ini + status dikerjakan (Ael)
            [
                'kode_order' => 'ORD-DEMO-003',
                'klien_id' => $clients->get(2)?->id ?? $clients[0]->id,
                'layanan_id' => $services->get(2)?->id ?? $services[0]->id,
                'desainer_id' => $ael->id,
                'judul' => 'Banner Streamer Alpha',
                'deadline' => $hariIni->toDateString(),
                'harga_final' => 180000,
                'status' => 'dikerjakan',
                'tahap' => 'final_file',
                'bayar_status' => 'lunas',
                'bayar_nominal' => 180000,
                'bayar_tanggal' => $hariIni->copy()->subDays(3)->toDateString(),
                'bayar_metode' => 'ewallet',
            ],
            // Mendekati deadline H+2 + status antrian (belum ditugaskan)
            [
                'kode_order' => 'ORD-DEMO-004',
                'klien_id' => $clients[0]->id,
                'layanan_id' => $services[0]->id,
                'desainer_id' => null,
                'judul' => 'Logo Monogram Komunitas',
                'deadline' => $hariIni->copy()->addDays(2)->toDateString(),
                'harga_final' => 200000,
                'status' => 'antrian',
                'tahap' => null,
                'bayar_status' => 'lunas',
                'bayar_nominal' => 200000,
                'bayar_tanggal' => $hariIni->copy()->subDays(1)->toDateString(),
                'bayar_metode' => 'qris',
            ],
            // Mendekati deadline H+3 + status revisi (Ael)
            [
                'kode_order' => 'ORD-DEMO-005',
                'klien_id' => $clients->get(1)?->id ?? $clients[0]->id,
                'layanan_id' => $services->get(1)?->id ?? $services[0]->id,
                'desainer_id' => $ael->id,
                'judul' => 'Poster Roster Musim Baru',
                'deadline' => $hariIni->copy()->addDays(3)->toDateString(),
                'harga_final' => 175000,
                'status' => 'revisi',
                'tahap' => 'finishing',
                'bayar_status' => 'lunas',
                'bayar_nominal' => 175000,
                'bayar_tanggal' => $hariIni->copy()->subDays(2)->toDateString(),
                'bayar_metode' => 'transfer',
            ],
            // Order aktif di luar batas H+3 (Farhan, tahap NULL = belum mulai)
            [
                'kode_order' => 'ORD-DEMO-006',
                'klien_id' => $clients->get(2)?->id ?? $clients[0]->id,
                'layanan_id' => $services->get(2)?->id ?? $services[0]->id,
                'desainer_id' => $farhan->id,
                'judul' => 'Banner Event Akhir Tahun',
                'deadline' => $hariIni->copy()->addDays(6)->toDateString(),
                'harga_final' => 220000,
                'status' => 'dikerjakan',
                'tahap' => null,
                'bayar_status' => 'lunas',
                'bayar_nominal' => 220000,
                'bayar_tanggal' => $hariIni->toDateString(),
                'bayar_metode' => 'qris',
            ],
            // Menunggu pembayaran + bukti menunggu verifikasi
            [
                'kode_order' => 'ORD-DEMO-007',
                'klien_id' => $clients[0]->id,
                'layanan_id' => $services[0]->id,
                'desainer_id' => null,
                'judul' => 'Mascot Emote Channel',
                'deadline' => $hariIni->copy()->addDays(5)->toDateString(),
                'harga_final' => 300000,
                'status' => 'menunggu_pembayaran',
                'tahap' => null,
                'bayar_status' => 'menunggu_verifikasi',
                'bayar_nominal' => 300000,
                'bayar_tanggal' => $hariIni->toDateString(),
                'bayar_metode' => 'transfer',
            ],
            // Menunggu pembayaran + harga_final masih NULL
            [
                'kode_order' => 'ORD-DEMO-008',
                'klien_id' => $clients->get(1)?->id ?? $clients[0]->id,
                'layanan_id' => $services->get(1)?->id ?? $services[0]->id,
                'desainer_id' => null,
                'judul' => 'Poster Promo Turnamen',
                'deadline' => $hariIni->copy()->addDays(8)->toDateString(),
                'harga_final' => null,
                'status' => 'menunggu_pembayaran',
                'tahap' => null,
                'bayar_status' => 'belum_bayar',
                'bayar_nominal' => 0,
                'bayar_tanggal' => null,
                'bayar_metode' => null,
            ],
            // Order selesai bulan ini (Farhan)
            [
                'kode_order' => 'ORD-DEMO-009',
                'klien_id' => $clients->get(2)?->id ?? $clients[0]->id,
                'layanan_id' => $services[0]->id,
                'desainer_id' => $farhan->id,
                'judul' => 'Logo Squad Phoenix',
                'deadline' => $hariIni->copy()->subDays(1)->toDateString(),
                'harga_final' => 350000,
                'status' => 'selesai',
                'tahap' => 'final_file',
                'link_hasil' => 'https://drive.google.com/drive/folders/demo-phoenix',
                'selesai_pada' => $hariIni->copy()->subDays(1)->setTime(16, 0),
                'bayar_status' => 'lunas',
                'bayar_nominal' => 350000,
                'bayar_tanggal' => $hariIni->copy()->subDays(3)->toDateString(),
                'bayar_metode' => 'qris',
            ],
        ];

        // Tambah 1 order untuk desainer nonaktif (jika ada) guna memastikan filter is_active bekerja
        if ($rakaNonaktif) {
            $daftarOrder[] = [
                'kode_order' => 'ORD-DEMO-010',
                'klien_id' => $clients[0]->id,
                'layanan_id' => $services[0]->id,
                'desainer_id' => $rakaNonaktif->id,
                'judul' => 'Order Lama Desainer Nonaktif',
                'deadline' => $hariIni->copy()->addDays(4)->toDateString(),
                'harga_final' => 150000,
                'status' => 'selesai',
                'tahap' => 'final_file',
                'link_hasil' => 'https://drive.google.com/drive/folders/demo-lama',
                'selesai_pada' => $hariIni->copy()->subMonth()->endOfMonth(),
                'bayar_status' => 'lunas',
                'bayar_nominal' => 150000,
                'bayar_tanggal' => $hariIni->copy()->subMonth()->toDateString(),
                'bayar_metode' => 'transfer',
            ];
        }

        $hasPembayaranTable = Schema::hasTable('pembayaran');

        foreach ($daftarOrder as $item) {
            $layanan = $services->firstWhere('id', $item['layanan_id']) ?? $services[0];

            $order = Order::updateOrCreate(
                ['kode_order' => $item['kode_order']],
                [
                    'klien_id' => $item['klien_id'],
                    'layanan_id' => $item['layanan_id'],
                    'desainer_id' => $item['desainer_id'],
                    'judul' => $item['judul'],
                    'subjudul' => 'Data simulasi pengujian modul dashboard & laporan',
                    'warna_tema' => 'Biru Gelap & Putih',
                    'referensi' => 'https://example.com/referensi',
                    'deadline' => $item['deadline'],
                    'catatan' => 'Dibuat oleh DashboardDemoSeeder',
                    'harga_standar' => $layanan->harga_standar,
                    'harga_final' => $item['harga_final'],
                    'status' => $item['status'],
                    'tahap' => $item['tahap'],
                    'link_hasil' => $item['link_hasil'] ?? null,
                    'link_preview' => $item['link_preview'] ?? null,
                    'dibuat_oleh' => $owner?->id,
                    'selesai_pada' => $item['selesai_pada'] ?? null,
                ]
            );

            if ($hasPembayaranTable) {
                Pembayaran::updateOrCreate(
                    ['order_id' => $order->id],
                    [
                        'nominal_diterima' => $item['bayar_nominal'],
                        'tanggal_bayar' => $item['bayar_tanggal'],
                        'metode' => $item['bayar_metode'],
                        'status' => $item['bayar_status'],
                        'is_pengecualian' => false,
                        'alasan_pengecualian' => null,
                        'bukti_catatan' => 'Simulasi DashboardDemoSeeder',
                        'diverifikasi_oleh' => $item['bayar_status'] === 'lunas' ? $owner?->id : null,
                        'diverifikasi_pada' => $item['bayar_status'] === 'lunas' ? now() : null,
                    ]
                );
            }
        }

        $this->command->info('DashboardDemoSeeder selesai dijalankan (' . count($daftarOrder) . ' order demo).');
    }
}

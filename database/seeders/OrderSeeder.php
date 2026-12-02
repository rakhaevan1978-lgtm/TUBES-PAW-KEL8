<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\Client;
use App\Models\Service;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $client = Client::first();
        $service = Service::first();

        if (!$client || !$service) {
            $this->command->warn(
                'Data Client atau Service belum tersedia. OrderSeeder dilewati.'
            );

            return;
        }

       Order::updateOrCreate(
            ['kode_order' => 'ORD-202612-001'],
            [
                'klien_id' => $client->id,
                'layanan_id' => $service->id,
                'judul' => 'Desain Identitas Brand',
                'subjudul' => 'Konsep visual untuk bisnis baru',
                'warna_tema' => 'Biru dan putih',
                'referensi' => null,
                'deadline' => now()->addDays(7)->toDateString(),
                'catatan' => 'Contoh data order untuk pengujian.',
                'harga_standar' => $service->harga_standar,
                'harga_final' => null,
                'status' => 'menunggu_pembayaran',
                'tahap' => null,
                'link_hasil' => null,
                'desainer_id' => null,
                'dibuat_oleh' => null,
                'selesai_pada' => null,
            ]
        );
    }
}

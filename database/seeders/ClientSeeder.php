<?php

namespace Database\Seeders;

use App\Models\Client;
use Illuminate\Database\Seeder;

class ClientSeeder extends Seeder
{
    public function run(): void
    {
        $clients = [
            [
                'nama' => 'Andi Pratama',
                'email' => 'andi@gmail.com',
                'nomor_whatsapp' => '081234567801',
                'catatan' => 'Klien untuk desain logo',
            ],
            [
                'nama' => 'Siti Rahma',
                'email' => 'siti@gmail.com',
                'nomor_whatsapp' => '081234567802',
                'catatan' => 'Klien untuk desain poster',
            ],
            [
                'nama' => 'Budi Santoso',
                'email' => null,
                'nomor_whatsapp' => '081234567803',
                'catatan' => 'Klien untuk desain branding',
            ],
        ];

        foreach ($clients as $client) {
            Client::updateOrCreate(
                ['nomor_whatsapp' => $client['nomor_whatsapp']],
                $client
            );
        }
    }
}

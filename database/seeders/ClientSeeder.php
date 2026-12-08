<?php

namespace Database\Seeders;

use App\Models\Client;
use Illuminate\Database\Seeder;

class ClientSeeder extends Seeder
{
    public function run(): void
    {
        $clients = [
            ['nama' => 'Andi Pratama', 'email' => 'andi@gmail.com', 'nomor_whatsapp' => '081234567801', 'catatan' => 'Klien untuk desain logo tim esports'],
            ['nama' => 'Siti Rahma', 'email' => 'siti@gmail.com', 'nomor_whatsapp' => '081234567802', 'catatan' => 'Klien untuk desain poster event kampus'],
            ['nama' => 'Budi Santoso', 'email' => null, 'nomor_whatsapp' => '081234567803', 'catatan' => 'Klien langganan untuk kebutuhan branding'],
            ['nama' => 'Dimas Saputra', 'email' => 'dimas.esports@gmail.com', 'nomor_whatsapp' => '081234567804', 'catatan' => 'Manajer tim Garuda Esports'],
            ['nama' => 'Nadia Kusuma', 'email' => 'nadia.stream@gmail.com', 'nomor_whatsapp' => '081234567805', 'catatan' => 'Content creator & streamer'],
            ['nama' => 'Reza Mahendra', 'email' => 'reza.mahendra@gmail.com', 'nomor_whatsapp' => '081234567806', 'catatan' => 'Penyelenggara turnamen komunitas'],
            ['nama' => 'Putri Ayuningtyas', 'email' => null, 'nomor_whatsapp' => '081234567807', 'catatan' => 'Order repeat poster & thumbnail'],
            ['nama' => 'Fajar Nugroho', 'email' => 'fajar.jersey@gmail.com', 'nomor_whatsapp' => '081234567808', 'catatan' => 'Komunitas futsal & gaming'],
        ];

        foreach ($clients as $client) {
            Client::updateOrCreate(
                ['nomor_whatsapp' => $client['nomor_whatsapp']],
                $client
            );
        }
    }
}
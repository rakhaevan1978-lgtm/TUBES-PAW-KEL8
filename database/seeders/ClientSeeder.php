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
                'nama' => 'Rafaello Kenzie',
                'email' => 'rafa.kenzie@gmail.com',
                'nomor_whatsapp' => '081234567801',
                'catatan' => 'Kapten tim Valorant kampus & repeat client',
            ],
            [
                'nama' => 'Nayla Putri',
                'email' => 'nayla.gg@gmail.com',
                'nomor_whatsapp' => '081234567802',
                'catatan' => 'Streamer Twitch & konten kreator cozy gaming',
            ],
            [
                'nama' => 'Kevan Pratama',
                'email' => 'kevan.vortex@gmail.com',
                'nomor_whatsapp' => '081234567803',
                'catatan' => 'Klien langganan untuk kebutuhan branding tim Vortex',
            ],
            [
                'nama' => 'Zia Alayna',
                'email' => 'zia.alayna@gmail.com',
                'nomor_whatsapp' => '081234567804',
                'catatan' => 'Manajer komunitas MLBB & event organizer',
            ],
            [
                'nama' => 'Dion Mahesa',
                'email' => 'dion.mahesa@gmail.com',
                'nomor_whatsapp' => '081234567805',
                'catatan' => 'YouTuber gaming & content creator FPS',
            ],
            [
                'nama' => 'Chika Aurelia',
                'email' => 'chika.aurel@gmail.com',
                'nomor_whatsapp' => '081234567806',
                'catatan' => 'VTuber & streamer Discord community',
            ],
            [
                'nama' => 'Rizky Kazu',
                'email' => 'kazu.esports@gmail.com',
                'nomor_whatsapp' => '081234567807',
                'catatan' => 'Founder tim amatir Kazu Esports',
            ],
            [
                'nama' => 'Athaillah Rayyan',
                'email' => 'rayyan.atha@gmail.com',
                'nomor_whatsapp' => '081234567808',
                'catatan' => 'Panitia turnamen esports antar-universitas',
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
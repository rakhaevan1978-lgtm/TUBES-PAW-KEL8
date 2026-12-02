<?php

namespace Database\Seeders;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ClientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('clients')->insert([
    [
        'nama' => 'Andi Pratama',
        'email' => 'andi@gmail.com',
        'nomor_whatsapp' => '081234567801',
        'catatan' => 'Klien untuk desain logo',
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'nama' => 'Siti Rahma',
        'email' => 'siti@gmail.com',
        'nomor_whatsapp' => '081234567802',
        'catatan' => 'Klien untuk desain poster',
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'nama' => 'Budi Santoso',
        'email' => null,
        'nomor_whatsapp' => '081234567803',
        'catatan' => 'Klien untuk desain branding',
        'created_at' => now(),
        'updated_at' => now(),
    ],
]);
    }
}

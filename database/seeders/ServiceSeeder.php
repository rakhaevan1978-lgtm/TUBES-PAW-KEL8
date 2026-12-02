<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'nama_layanan' => 'Desain Logo',
                'deskripsi' => 'Pembuatan desain logo untuk brand',
                'harga_standar' => 150000,
                'satuan' => 'desain',
                'estimasi_hari' => 5,
                'gambar' => null,
                'status' => 'aktif',
            ],
            [
                'nama_layanan' => 'Desain Poster',
                'deskripsi' => 'Pembuatan desain poster promosi',
                'harga_standar' => 100000,
                'satuan' => 'desain',
                'estimasi_hari' => 3,
                'gambar' => null,
                'status' => 'aktif',
            ],
            [
                'nama_layanan' => 'Desain Banner',
                'deskripsi' => 'Pembuatan desain banner',
                'harga_standar' => 120000,
                'satuan' => 'desain',
                'estimasi_hari' => 3,
                'gambar' => null,
                'status' => 'aktif',
            ],
        ];

        foreach ($services as $service) {
            Service::updateOrCreate(
                ['nama_layanan' => $service['nama_layanan']],
                $service
            );
        }
    }
}
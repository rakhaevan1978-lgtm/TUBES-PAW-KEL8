<?php

namespace Database\Seeders;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
 public function run(): void
{
    DB::table('services')->insert([
        [
            'nama_layanan' => 'Desain Logo',
            'deskripsi' => 'Pembuatan desain logo untuk brand',
            'harga_standar' => 500000,
            'satuan' => 'Proyek',
            'estimasi_hari' => 5,
            'gambar' => null,
            'status' => 'aktif',
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'nama_layanan' => 'Desain Poster',
            'deskripsi' => 'Pembuatan desain poster promosi',
            'harga_standar' => 250000,
            'satuan' => 'Desain',
            'estimasi_hari' => 3,
            'gambar' => null,
            'status' => 'aktif',
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'nama_layanan' => 'Desain Banner',
            'deskripsi' => 'Pembuatan desain banner digital',
            'harga_standar' => 300000,
            'satuan' => 'Desain',
            'estimasi_hari' => 3,
            'gambar' => null,
            'status' => 'aktif',
            'created_at' => now(),
            'updated_at' => now(),
        ],
    ]);
}
    }


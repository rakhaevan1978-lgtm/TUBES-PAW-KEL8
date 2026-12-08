<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            ['nama_layanan' => 'Desain Logo', 'deskripsi' => 'Pembuatan desain logo maskot atau monogram untuk tim esports, brand, dan komunitas.', 'harga_standar' => 150000, 'satuan' => 'logo', 'estimasi_hari' => 5, 'gambar' => null, 'status' => 'aktif'],
            ['nama_layanan' => 'Desain Poster', 'deskripsi' => 'Desain poster promosi, pengumuman turnamen, dan matchday siap unggah media sosial.', 'harga_standar' => 100000, 'satuan' => 'desain', 'estimasi_hari' => 3, 'gambar' => null, 'status' => 'aktif'],
            ['nama_layanan' => 'Desain Banner', 'deskripsi' => 'Desain banner event, header YouTube/Twitch, atau spanduk panggung turnamen.', 'harga_standar' => 120000, 'satuan' => 'desain', 'estimasi_hari' => 3, 'gambar' => null, 'status' => 'aktif'],
            ['nama_layanan' => 'Overlay Streamer', 'deskripsi' => 'Paket overlay live streaming (webcam frame, starting soon, intermission, dan alert).', 'harga_standar' => 200000, 'satuan' => 'paket', 'estimasi_hari' => 6, 'gambar' => null, 'status' => 'aktif'],
            ['nama_layanan' => 'Desain Jersey Esports', 'deskripsi' => 'Desain jersey full-print depan belakang beserta mockup 3D siap cetak konveksi.', 'harga_standar' => 180000, 'satuan' => 'desain', 'estimasi_hari' => 4, 'gambar' => null, 'status' => 'aktif'],
            ['nama_layanan' => 'Thumbnail YouTube', 'deskripsi' => 'Desain thumbnail click-worthy resolusi tinggi untuk konten gaming dan vlog.', 'harga_standar' => 65000, 'satuan' => 'desain', 'estimasi_hari' => 2, 'gambar' => null, 'status' => 'aktif'],
        ];

        foreach ($services as $service) {
            Service::updateOrCreate(
                ['nama_layanan' => $service['nama_layanan']],
                $service
            );
        }
    }
}
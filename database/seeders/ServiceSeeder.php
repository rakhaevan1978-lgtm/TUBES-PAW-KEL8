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
                'nama_layanan' => 'Mascot Emote',
                'deskripsi' => 'Paket 5 variasi ekspresi mascot emote (format PNG + PSD), cocok untuk Twitch & Discord, dengan revisi hingga puas.',
                'harga_standar' => 325000,
                'satuan' => '5 emote',
                'estimasi_hari' => 5,
                'gambar' => null,
                'status' => 'aktif',
            ],
            [
                'nama_layanan' => 'Overlay Streaming',
                'deskripsi' => 'Paket overlay live streaming lengkap (Starting + BRB + Ending, alert animasi, panel stream) dalam format OBS-ready.',
                'harga_standar' => 250000,
                'satuan' => 'paket',
                'estimasi_hari' => 6,
                'gambar' => null,
                'status' => 'aktif',
            ],
            [
                'nama_layanan' => 'Jersey Design',
                'deskripsi' => 'Custom full body jersey design (Front + Back view) dalam format print-ready beserta file vektor AI/CDR.',
                'harga_standar' => 100000,
                'satuan' => 'design',
                'estimasi_hari' => 4,
                'gambar' => null,
                'status' => 'aktif',
            ],
            [
                'nama_layanan' => 'Logo Esports',
                'deskripsi' => 'Full brand identity logo esports dengan variasi logo lengkap, color palette + guide, serta format PNG + AI.',
                'harga_standar' => 175000,
                'satuan' => 'logo',
                'estimasi_hari' => 5,
                'gambar' => null,
                'status' => 'aktif',
            ],
            [
                'nama_layanan' => 'Logo Monogram',
                'deskripsi' => 'Desain logo monogram custom bergaya minimalis & elegan dalam format PNG + AI dengan revisi unlimited.',
                'harga_standar' => 175000,
                'satuan' => 'logo',
                'estimasi_hari' => 4,
                'gambar' => null,
                'status' => 'aktif',
            ],
            [
                'nama_layanan' => 'Poster Esports',
                'deskripsi' => 'Poster esports bergaya cinematic visual dengan typography premium, format PNG + PDF siap cetak maupun digital.',
                'harga_standar' => 75000,
                'satuan' => 'poster',
                'estimasi_hari' => 3,
                'gambar' => null,
                'status' => 'aktif',
            ],
            [
                'nama_layanan' => 'Banner Website',
                'deskripsi' => 'Desain web banner dalam multiple ukuran dengan format PNG + PSD yang siap upload.',
                'harga_standar' => 75000,
                'satuan' => 'banner',
                'estimasi_hari' => 3,
                'gambar' => null,
                'status' => 'aktif',
            ],
            [
                'nama_layanan' => 'Thumbnail Gaming',
                'deskripsi' => 'Thumbnail gaming bergaya click-bait yang dioptimalkan untuk YouTube (PNG 1280x720) guna meningkatkan CTR.',
                'harga_standar' => 75000,
                'satuan' => 'thumbnail',
                'estimasi_hari' => 2,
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
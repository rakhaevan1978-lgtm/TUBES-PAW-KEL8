<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            ClientSeeder::class,
            ServiceSeeder::class,
            OrderSeeder::class,
            PembayaranSeeder::class,
            RevisiSeeder::class,
        ]);
    }
}
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * Seluruh data demo telah disatukan ke DatabaseSeeder
 * agar tidak terjadi penumpukan data ganda.
 */
class DashboardDemoSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(DatabaseSeeder::class);
    }
}

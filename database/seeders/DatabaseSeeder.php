<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            PeranSeeder::class,
            PengaturanSeeder::class,
            PenggunaSeeder::class,
            ProgramSeeder::class,
            PengajuanSeeder::class,
            InformasiSeeder::class,
        ]);
    }
}

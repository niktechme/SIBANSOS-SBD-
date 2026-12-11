<?php

namespace Database\Seeders;

use App\Models\Pengaturan;
use App\Support\Pengaturan as KatalogPengaturan;
use Illuminate\Database\Seeder;

class PengaturanSeeder extends Seeder
{
    /**
     * Nilai awal: [nilai, tipe, grup].
     *
     * @var array<string, array{0: ?string, 1: string, 2: string}>
     */
    public const BAKU = KatalogPengaturan::BAWAAN;

    public function run(): void
    {
        foreach (self::BAKU as $kunci => [$nilai, $tipe, $grup]) {
            Pengaturan::firstOrCreate(
                ['kunci' => $kunci],
                ['nilai' => $nilai, 'tipe' => $tipe, 'grup' => $grup]
            );
        }
    }
}

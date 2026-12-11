<?php

namespace Database\Factories;

use App\Models\BerkasPengajuan;
use App\Models\Pengajuan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BerkasPengajuan>
 */
class BerkasPengajuanFactory extends Factory
{
    public function definition(): array
    {
        $jenis = fake()->randomElement(BerkasPengajuan::JENIS);

        return [
            'pengajuan_id' => Pengajuan::factory(),
            'jenis' => $jenis,
            'nama_file' => $jenis.'-'.fake()->uuid().'.pdf',
            'path' => 'contoh/'.$jenis.'.pdf',
            'mime' => 'application/pdf',
            'ukuran_byte' => fake()->numberBetween(50000, 400000),
        ];
    }
}

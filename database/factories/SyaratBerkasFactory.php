<?php

namespace Database\Factories;

use App\Models\Program;
use App\Models\SyaratBerkas;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SyaratBerkas>
 */
class SyaratBerkasFactory extends Factory
{
    public function definition(): array
    {
        return [
            'program_id' => Program::factory(),
            'nama' => 'Berkas '.fake()->words(2, true),
            'wajib' => true,
            'jenis_berkas' => SyaratBerkas::JENIS_DOKUMEN_ATAU_GAMBAR,
            'urutan' => 0,
            'keterangan' => null,
        ];
    }
}

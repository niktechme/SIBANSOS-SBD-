<?php

namespace Database\Factories;

use App\Models\PenerimaBantuan;
use App\Models\Pengajuan;
use App\Models\Program;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PenerimaBantuan>
 */
class PenerimaBantuanFactory extends Factory
{
    public function definition(): array
    {
        return [
            'pengajuan_id' => Pengajuan::factory(),
            'program_id' => Program::factory(),
            'periode' => now()->format('Y'),
            'ditetapkan_oleh' => User::factory(),
            'keterangan' => null,
        ];
    }
}

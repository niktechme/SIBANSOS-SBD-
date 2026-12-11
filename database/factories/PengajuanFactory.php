<?php

namespace Database\Factories;

use App\Enums\StatusPengajuan;
use App\Models\Pengajuan;
use App\Models\Program;
use App\Models\User;
use App\Services\NomorPengajuan;
use App\Support\NikHelper;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Pengajuan>
 */
class PengajuanFactory extends Factory
{
    public function definition(): array
    {
        $nik = fake()->numerify('################');

        return [
            'nomor' => null,
            'user_id' => User::factory(),
            'program_id' => Program::factory(),
            'nama_lengkap' => fake()->name(),
            'nik' => $nik,
            'nik_terakhir' => NikHelper::akhir($nik),
            'no_kk' => fake()->numerify('################'),
            'tempat_lahir' => fake()->city(),
            'tanggal_lahir' => fake()->date(),
            'alamat' => fake()->address(),
            'desa' => fake()->city(),
            'kecamatan' => fake()->city(),
            'no_hp' => fake()->numerify('08##########'),
            'anggota_keluarga' => fake()->numberBetween(1, 6),
            'penghasilan_bulanan' => fake()->numberBetween(0, 2000000),
            'alasan' => fake()->sentence(),
            'status' => StatusPengajuan::Diajukan,
        ];
    }

    public function configure(): static
    {
        return $this->afterCreating(function (Pengajuan $pengajuan): void {
            if ($pengajuan->nomor === null) {
                NomorPengajuan::tetapkan($pengajuan);
            }
        });
    }
}

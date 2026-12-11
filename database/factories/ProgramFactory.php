<?php

namespace Database\Factories;

use App\Models\Program;
use App\Models\SyaratBerkas;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Program>
 */
class ProgramFactory extends Factory
{
    public function definition(): array
    {
        return [
            'kode' => strtoupper(fake()->unique()->lexify('???')),
            'nama' => 'Bantuan '.fake()->words(3, true),
            'deskripsi' => fake()->paragraph(),
            'prosedur' => fake()->paragraph(),
            'tanggal_mulai' => now()->startOfYear()->toDateString(),
            'tanggal_selesai' => now()->endOfYear()->toDateString(),
            'is_aktif' => true,
            'dokumen_wajib' => ['ktp', 'kk'],
        ];
    }

    public function configure(): static
    {
        return $this->afterCreating(function (Program $program): void {
            if ($program->syaratBerkas()->exists()) {
                return;
            }

            $urutan = 0;
            foreach ([
                ['KTP', true, SyaratBerkas::JENIS_DOKUMEN_ATAU_GAMBAR],
                ['Kartu Keluarga', true, SyaratBerkas::JENIS_DOKUMEN_ATAU_GAMBAR],
                ['SKTM', false, SyaratBerkas::JENIS_DOKUMEN_ATAU_GAMBAR],
                ['Foto rumah', false, SyaratBerkas::JENIS_GAMBAR_SAJA],
            ] as [$nama, $wajib, $jenis]) {
                $program->syaratBerkas()->create([
                    'nama' => $nama, 'wajib' => $wajib, 'jenis_berkas' => $jenis, 'urutan' => $urutan++,
                ]);
            }
        });
    }
}

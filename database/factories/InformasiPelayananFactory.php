<?php

namespace Database\Factories;

use App\Models\InformasiPelayanan;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<InformasiPelayanan>
 */
class InformasiPelayananFactory extends Factory
{
    public function definition(): array
    {
        $judul = fake()->sentence(6);

        return [
            'judul' => $judul,
            'slug' => Str::slug($judul).'-'.fake()->unique()->numberBetween(100, 999),
            'isi' => fake()->paragraphs(2, true),
            'jenis' => fake()->randomElement(InformasiPelayanan::daftarJenis()),
            'program_id' => null,
            'tanggal_tayang' => now()->subDays(fake()->numberBetween(0, 10))->toDateString(),
            'tanggal_berakhir' => fake()->optional()->passthrough(now()->addDays(fake()->numberBetween(10, 60))->toDateString()),
            'diterbitkan' => true,
            'dibuat_oleh' => User::factory(),
        ];
    }
}

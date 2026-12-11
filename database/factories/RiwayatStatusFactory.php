<?php

namespace Database\Factories;

use App\Enums\StatusPengajuan;
use App\Models\Pengajuan;
use App\Models\RiwayatStatus;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<RiwayatStatus>
 */
class RiwayatStatusFactory extends Factory
{
    public function definition(): array
    {
        return [
            'pengajuan_id' => Pengajuan::factory(),
            'dari_status' => StatusPengajuan::Diajukan,
            'ke_status' => StatusPengajuan::DalamVerifikasi,
            'user_id' => User::factory(),
            'catatan' => fake()->sentence(),
        ];
    }
}

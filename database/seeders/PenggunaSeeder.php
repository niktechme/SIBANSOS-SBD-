<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class PenggunaSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@sibansos.test'],
            ['name' => 'Administrator', 'password' => 'password']
        );
        $admin->syncRoles(['Administrator']);

        foreach (['Petugas Satu', 'Petugas Dua'] as $i => $nama) {
            $petugas = User::firstOrCreate(
                ['email' => 'petugas'.($i + 1).'@sibansos.test'],
                ['name' => $nama, 'password' => 'password']
            );
            $petugas->syncRoles(['Petugas']);
        }

        foreach (['Marta Lodok', 'Yohanis Malo', 'Maria Deta', 'Petrus Kaka'] as $i => $nama) {
            $warga = User::firstOrCreate(
                ['email' => 'warga'.($i + 1).'@sibansos.test'],
                ['name' => $nama, 'password' => 'password']
            );
            $warga->syncRoles(['Masyarakat']);
        }
    }
}

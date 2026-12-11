<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class PeranSeeder extends Seeder
{
    public const IZIN = [
        'program.kelola',
        'informasi.kelola',
        'pengajuan.kelola',
        'pengajuan.verifikasi',
        'penerima.kelola',
        'laporan.lihat',
        'pengguna.kelola',
        'peran.kelola',
        'log.lihat',
        'pengaturan.kelola',
    ];

    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        foreach (self::IZIN as $nama) {
            Permission::firstOrCreate(['name' => $nama, 'guard_name' => 'web']);
        }

        $admin = Role::firstOrCreate(['name' => 'Administrator', 'guard_name' => 'web']);
        $admin->syncPermissions(Permission::all());

        $petugas = Role::firstOrCreate(['name' => 'Petugas', 'guard_name' => 'web']);
        $petugas->syncPermissions([
            'program.kelola',
            'informasi.kelola',
            'pengajuan.kelola',
            'pengajuan.verifikasi',
            'penerima.kelola',
            'laporan.lihat',
        ]);

        Role::firstOrCreate(['name' => 'Masyarakat', 'guard_name' => 'web']);
    }
}

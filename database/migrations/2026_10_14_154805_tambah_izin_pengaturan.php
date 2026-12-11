<?php

use Illuminate\Database\Migrations\Migration;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

return new class extends Migration
{
    public function up(): void
    {
        $izin = Permission::firstOrCreate(['name' => 'pengaturan.kelola', 'guard_name' => 'web']);

        Role::firstOrCreate(['name' => 'Administrator', 'guard_name' => 'web'])
            ->givePermissionTo($izin);

        app()[PermissionRegistrar::class]->forgetCachedPermissions();
    }

    public function down(): void
    {
        Permission::where('name', 'pengaturan.kelola')->delete();

        app()[PermissionRegistrar::class]->forgetCachedPermissions();
    }
};

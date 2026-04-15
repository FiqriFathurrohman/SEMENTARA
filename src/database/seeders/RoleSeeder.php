<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
// TAMBAHKAN DUA BARIS INI:
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cache permission (biar gak nyangkut)
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Buat Role
        $admin = Role::create(['name' => 'admin']);
        $teknisi = Role::create(['name' => 'teknisi']);

        // Buat Permission
        Permission::create(['name' => 'manage-users']);
        Permission::create(['name' => 'view-boss-price']);
        Permission::create(['name' => 'input-absensi']);

        // Kasih akses
        $admin->givePermissionTo(Permission::all());
        $teknisi->givePermissionTo(['input-absensi']);
    }
}
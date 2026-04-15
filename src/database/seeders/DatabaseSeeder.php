<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

final class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Membuat Role super_admin terlebih dahulu agar sistem punya "Kunci"
        // Kita pakai guard 'web' karena Filament standar menggunakannya
        $role = Role::firstOrCreate(['name' => 'super_admin', 'guard_name' => 'web']);

        // 2. Membuat User Admin (Gunakan email yang biasa Anda pakai)
        $user = User::updateOrCreate(
            ['email' => 'email@fizacore.com'], // Cek email ini saat login
            [
                'name' => 'Admin Fiza',
                'password' => Hash::make('password123'), // Ganti sesuai keinginan
                'is_active' => true,
            ]
        );

        // 3. Pasangkan Role ke User
        $user->assignRole($role);

        // 4. Jalankan Shield Generate secara otomatis tanpa tanya-tanya lagi
        // Ini akan memindai UserResource agar Permission-nya masuk ke database
        $this->command->call('shield:generate', ['--panel' => 'admin']);

        $this->command->info('BERHASIL: User sudah jadi Super Admin dan Menu harusnya muncul!');
    }
}

<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class SuperAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Pastikan cache permission dibersihkan
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // Ambil nama role super admin dari konfigurasi Shield (fallback: 'super_admin')
        $superAdminRoleName = config('filament-shield.super_admin.name', 'super_admin');

        // Buat role super_admin jika belum ada
        $role = Role::firstOrCreate([
            'name' => $superAdminRoleName,
            'guard_name' => config('auth.defaults.guard', 'web'),
        ]);

        // Buat atau perbarui user admin@admin.com
        $user = User::updateOrCreate(
            ['email' => 'admin@admin.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('12121212'),
            ]
        );

        // Assign role super_admin ke user jika belum terpasang
        if (!$user->hasRole($superAdminRoleName)) {
            $user->assignRole($superAdminRoleName);
        }
    }
}

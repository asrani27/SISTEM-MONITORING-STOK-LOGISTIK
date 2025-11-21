<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Admin BPBD user
        User::firstOrCreate([
            'email' => 'admin_bpbd@example.com'
        ], [
            'name' => 'Admin BPBD',
            'username' => 'admin_bpbd',
            'password' => Hash::make('admin_bpbd'),
            'role' => 'admin_bpbd',
        ]);

        // Create Admin Desa user
        User::firstOrCreate([
            'email' => 'admin_desa@example.com'
        ], [
            'name' => 'Admin Desa',
            'username' => 'admin_desa',
            'password' => Hash::make('admin_desa'),
            'role' => 'admin_desa',
        ]);

        // Create Supplier user
        User::firstOrCreate([
            'email' => 'supplier@example.com'
        ], [
            'name' => 'Supplier',
            'username' => 'supplier',
            'password' => Hash::make('supplier'),
            'role' => 'supplier',
        ]);

        // Create additional sample users for testing
        User::firstOrCreate([
            'email' => 'ahmad@example.com'
        ], [
            'name' => 'Ahmad Wijaya',
            'username' => 'ahmad_wijaya',
            'password' => Hash::make('password123'),
            'role' => 'admin_bpbd',
        ]);

        User::firstOrCreate([
            'email' => 'siti@example.com'
        ], [
            'name' => 'Siti Nurhaliza',
            'username' => 'siti_nurhaliza',
            'password' => Hash::make('password123'),
            'role' => 'admin_desa',
        ]);

        User::firstOrCreate([
            'email' => 'info@suksesmakmur.com'
        ], [
            'name' => 'PT. Sukses Makmur',
            'username' => 'sukses_makmur',
            'password' => Hash::make('password123'),
            'role' => 'supplier',
        ]);

        // Create Kabid Kedlog user
        User::firstOrCreate([
            'email' => 'kabid-kedlog@example.com'
        ], [
            'name' => 'kabid-kedlog',
            'username' => 'kabid-kedlog',
            'password' => Hash::make('kabid-kedlog'),
            'role' => 'kabid-kedlog',
        ]);
    }
}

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
        User::create([
            'name' => 'Admin BPBD',
            'email' => 'admin_bpbd@example.com',
            'username' => 'admin_bpbd',
            'password' => Hash::make('admin_bpbd'),
            'role' => 'admin_bpbd',
        ]);

        // Create Admin Desa user
        User::create([
            'name' => 'Admin Desa',
            'email' => 'admin_desa@example.com',
            'username' => 'admin_desa',
            'password' => Hash::make('admin_desa'),
            'role' => 'admin_desa',
        ]);

        // Create Supplier user
        User::create([
            'name' => 'Supplier',
            'email' => 'supplier@example.com',
            'username' => 'supplier',
            'password' => Hash::make('supplier'),
            'role' => 'supplier',
        ]);

        // Create additional sample users for testing
        User::create([
            'name' => 'Ahmad Wijaya',
            'email' => 'ahmad@example.com',
            'username' => 'ahmad_wijaya',
            'password' => Hash::make('password123'),
            'role' => 'admin_bpbd',
        ]);

        User::create([
            'name' => 'Siti Nurhaliza',
            'email' => 'siti@example.com',
            'username' => 'siti_nurhaliza',
            'password' => Hash::make('password123'),
            'role' => 'admin_desa',
        ]);

        User::create([
            'name' => 'PT. Sukses Makmur',
            'email' => 'info@suksesmakmur.com',
            'username' => 'sukses_makmur',
            'password' => Hash::make('password123'),
            'role' => 'supplier',
        ]);
    }
}

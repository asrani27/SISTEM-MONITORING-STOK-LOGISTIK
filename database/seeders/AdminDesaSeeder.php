<?php

namespace Database\Seeders;

use App\Models\AdminDesa;
use App\Models\User;
use Illuminate\Database\Seeder;

class AdminDesaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ambil user dengan role admin_desa
        $user1 = User::where('role', 'admin_desa')->first();
        $user2 = User::where('role', 'admin_desa')->skip(1)->first();

        if ($user1) {
            AdminDesa::create([
                'nama' => 'Admin Desa Sukamaju',
                'jabatan' => 'Kepala Desa',
                'desa' => 'Sukamaju',
                'user_id' => $user1->id,
            ]);
        }

        if ($user2) {
            AdminDesa::create([
                'nama' => 'Admin Desa Mekarjaya',
                'jabatan' => 'Sekretaris Desa',
                'desa' => 'Mekarjaya',
                'user_id' => $user2->id,
            ]);
        }
    }
}

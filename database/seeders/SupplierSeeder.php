<?php

namespace Database\Seeders;

use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Seeder;

class SupplierSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ambil user dengan role supplier
        $user1 = User::where('role', 'supplier')->first();
        $user2 = User::where('role', 'supplier')->skip(1)->first();
        $user3 = User::where('role', 'supplier')->skip(2)->first();

        if ($user1) {
            Supplier::create([
                'nama' => 'PT. Semesta Jaya Abadi',
                'alamat' => 'Jl. Industri No. 100, Jakarta Pusat',
                'telp' => '021-1234567',
                'email' => 'info@semestajaya.com',
                'user_id' => $user1->id,
            ]);
        }

        if ($user2) {
            Supplier::create([
                'nama' => 'CV. Mitra Sejahtera',
                'alamat' => 'Jl. Sudirman No. 250, Surabaya',
                'telp' => '031-7654321',
                'email' => 'contact@mitrasejahtera.co.id',
                'user_id' => $user2->id,
            ]);
        }

        if ($user3) {
            Supplier::create([
                'nama' => 'UD. Berkah Mulia',
                'alamat' => 'Jl. Gatot Subroto No. 88, Bandung',
                'telp' => '022-9876543',
                'email' => 'ud.berkahmulia@gmail.com',
                'user_id' => $user3->id,
            ]);
        }
    }
}

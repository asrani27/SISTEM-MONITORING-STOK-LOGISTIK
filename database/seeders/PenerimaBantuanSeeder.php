<?php

namespace Database\Seeders;

use App\Models\PenerimaBantuan;
use Illuminate\Database\Seeder;

class PenerimaBantuanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        PenerimaBantuan::create([
            'nama' => 'Ahmad Wijaya',
            'no_kk' => '3201011234560001',
            'nik' => '3201011234560001',
            'alamat' => 'Jl. Merdeka No. 10, RT 01/RW 01, Kelurahan Sukamaju',
            'telp' => '081234567890',
        ]);

        PenerimaBantuan::create([
            'nama' => 'Siti Nurhaliza',
            'no_kk' => '3201011234560002',
            'nik' => '3201011234560002',
            'alamat' => 'Jl. Kartini No. 25, RT 02/RW 01, Kelurahan Mekarjaya',
            'telp' => '082345678901',
        ]);

        PenerimaBantuan::create([
            'nama' => 'Budi Santoso',
            'no_kk' => '3201011234560003',
            'nik' => '3201011234560003',
            'alamat' => 'Jl. Pahlawan No. 15, RT 03/RW 02, Kelurahan Harapan',
            'telp' => '083456789012',
        ]);

        PenerimaBantuan::create([
            'nama' => 'Dewi Lestari',
            'no_kk' => '3201011234560004',
            'nik' => '3201011234560004',
            'alamat' => 'Jl. Sudirman No. 30, RT 04/RW 02, Kelurahan Jaya',
            'telp' => '084567890123',
        ]);

        PenerimaBantuan::create([
            'nama' => 'Eko Prasetyo',
            'no_kk' => '3201011234560005',
            'nik' => '3201011234560005',
            'alamat' => 'Jl. Gatot Subroto No. 5, RT 05/RW 03, Kelurahan Makmur',
            'telp' => '085678901234',
        ]);
    }
}

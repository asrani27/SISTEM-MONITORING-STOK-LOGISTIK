<?php

namespace Database\Seeders;

use App\Models\BarangBantuan;
use Illuminate\Database\Seeder;

class BarangBantuanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        BarangBantuan::create([
            'nama_barang' => 'Beras',
            'stok' => 1000,
            'satuan' => 'Kg',
            'harga' => 15000,
        ]);

        BarangBantuan::create([
            'nama_barang' => 'Minyak Goreng',
            'stok' => 500,
            'satuan' => 'Liter',
            'harga' => 25000,
        ]);

        BarangBantuan::create([
            'nama_barang' => 'Gula Pasir',
            'stok' => 750,
            'satuan' => 'Kg',
            'harga' => 18000,
        ]);

        BarangBantuan::create([
            'nama_barang' => 'Tepung Terigu',
            'stok' => 300,
            'satuan' => 'Kg',
            'harga' => 12000,
        ]);

        BarangBantuan::create([
            'nama_barang' => 'Mie Instan',
            'stok' => 2000,
            'satuan' => 'Dus',
            'harga' => 45000,
        ]);

        BarangBantuan::create([
            'nama_barang' => 'Sarden',
            'stok' => 800,
            'satuan' => 'Kaleng',
            'harga' => 15000,
        ]);

        BarangBantuan::create([
            'nama_barang' => 'Kecap',
            'stok' => 400,
            'satuan' => 'Botol',
            'harga' => 20000,
        ]);

        BarangBantuan::create([
            'nama_barang' => 'Teh Celup',
            'stok' => 1500,
            'satuan' => 'Dus',
            'harga' => 35000,
        ]);

        BarangBantuan::create([
            'nama_barang' => 'Kopi Bubuk',
            'stok' => 600,
            'satuan' => 'Kg',
            'harga' => 80000,
        ]);

        BarangBantuan::create([
            'nama_barang' => 'Air Mineral',
            'stok' => 3000,
            'satuan' => 'Botol',
            'harga' => 5000,
        ]);
    }
}

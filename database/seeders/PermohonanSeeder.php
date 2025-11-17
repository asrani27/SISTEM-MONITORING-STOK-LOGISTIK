<?php

namespace Database\Seeders;

use App\Models\Permohonan;
use App\Models\AdminDesa;
use Illuminate\Database\Seeder;

class PermohonanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ambil admin desa pertama untuk digunakan sebagai foreign key
        $adminDesa = AdminDesa::first();

        if ($adminDesa) {
            Permohonan::create([
                'admin_desa_id' => $adminDesa->id,
                'tanggal' => '2025-01-15',
                'jumlah_KK' => 10,
                'jumlah_jiwa' => 45,
                'prioritas_permohonan' => 'Sangat Tinggi',
                'lampiran_pendukung' => 'lampiran/permohonan_001.pdf',
            ]);

            Permohonan::create([
                'admin_desa_id' => $adminDesa->id,
                'tanggal' => '2025-01-20',
                'jumlah_KK' => 5,
                'jumlah_jiwa' => 20,
                'prioritas_permohonan' => 'Tinggi',
                'lampiran_pendukung' => 'lampiran/permohonan_002.pdf',
            ]);

            Permohonan::create([
                'admin_desa_id' => $adminDesa->id,
                'tanggal' => '2025-02-01',
                'jumlah_KK' => 8,
                'jumlah_jiwa' => 35,
                'prioritas_permohonan' => 'Sedang',
                'lampiran_pendukung' => 'lampiran/permohonan_003.pdf',
            ]);

            Permohonan::create([
                'admin_desa_id' => $adminDesa->id,
                'tanggal' => '2025-02-10',
                'jumlah_KK' => 3,
                'jumlah_jiwa' => 12,
                'prioritas_permohonan' => 'Rendah',
                'lampiran_pendukung' => 'lampiran/permohonan_004.pdf',
            ]);

            Permohonan::create([
                'admin_desa_id' => $adminDesa->id,
                'tanggal' => '2025-02-15',
                'jumlah_KK' => 15,
                'jumlah_jiwa' => 60,
                'prioritas_permohonan' => 'Sangat Tinggi',
                'lampiran_pendukung' => 'lampiran/permohonan_005.pdf',
            ]);

            Permohonan::create([
                'admin_desa_id' => $adminDesa->id,
                'tanggal' => '2025-02-20',
                'jumlah_KK' => 7,
                'jumlah_jiwa' => 28,
                'prioritas_permohonan' => 'Tinggi',
                'lampiran_pendukung' => 'lampiran/permohonan_006.pdf',
            ]);

            Permohonan::create([
                'admin_desa_id' => $adminDesa->id,
                'tanggal' => '2025-03-01',
                'jumlah_KK' => 4,
                'jumlah_jiwa' => 18,
                'prioritas_permohonan' => 'Sedang',
                'lampiran_pendukung' => 'lampiran/permohonan_007.pdf',
            ]);

            Permohonan::create([
                'admin_desa_id' => $adminDesa->id,
                'tanggal' => '2025-03-05',
                'jumlah_KK' => 6,
                'jumlah_jiwa' => 25,
                'prioritas_permohonan' => 'Rendah',
                'lampiran_pendukung' => 'lampiran/permohonan_008.pdf',
            ]);
        }
    }
}

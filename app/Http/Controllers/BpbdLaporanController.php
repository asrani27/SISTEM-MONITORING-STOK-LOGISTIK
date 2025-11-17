<?php

namespace App\Http\Controllers;

use App\Models\Permohonan;
use App\Models\Penyaluran;
use App\Models\DetailPenyaluran;
use App\Models\BarangBantuan;
use App\Models\PenerimaanBarang;
use Illuminate\Http\Request;

class BpbdLaporanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('bpbd.laporan.index');
    }

    /**
     * Generate PDF report
     */
    public function cetak(Request $request)
    {
        $request->validate([
            'bulan' => 'required|string',
            'tahun' => 'required|string|digits:4',
            'jenis_laporan' => 'required|in:rekap_permohonan,rekap_penyaluran,rekap_penerima,rekap_barang'
        ]);

        $bulan = $request->bulan;
        $tahun = $request->tahun;
        $jenisLaporan = $request->jenis_laporan;

        // Format nama bulan
        $namaBulan = $this->getNamaBulan($bulan);
        
        switch ($jenisLaporan) {
            case 'rekap_permohonan':
                return $this->cetakRekapPermohonan($bulan, $tahun, $namaBulan);
            
            case 'rekap_penyaluran':
                return $this->cetakRekapPenyaluran($bulan, $tahun, $namaBulan);
            
            case 'rekap_penerima':
                return $this->cetakRekapPenerima($bulan, $tahun, $namaBulan);
            
            case 'rekap_barang':
                return $this->cetakRekapBarang($bulan, $tahun, $namaBulan);
            
            default:
                return redirect()->back()->with('error', 'Jenis laporan tidak valid.');
        }
    }

    private function cetakRekapPermohonan($bulan, $tahun, $namaBulan)
    {
        $data = Permohonan::with(['adminDesa'])
            ->whereYear('tanggal', $tahun)
            ->whereMonth('tanggal', $bulan)
            ->orderBy('tanggal', 'desc')
            ->get();

        $totalPermohonan = $data->count();
        $totalDiterima = $data->where('status', 'diterima')->count();
        $totalDiproses = $data->where('status', 'diproses')->count();
        $totalDitolak = $data->where('status', 'ditolak')->count();

        $viewData = [
            'title' => "Rekap Permohonan Bantuan",
            'periode' => "$namaBulan $tahun",
            'data' => $data,
            'totalPermohonan' => $totalPermohonan,
            'totalDiterima' => $totalDiterima,
            'totalDiproses' => $totalDiproses,
            'totalDitolak' => $totalDitolak,
            'bulan' => $bulan,
            'tahun' => $tahun
        ];

        // Untuk sementara return view, nanti bisa diganti dengan PDF generation
        return view('bpbd.laporan.pdf.rekap_permohonan', $viewData);
    }

    private function cetakRekapPenyaluran($bulan, $tahun, $namaBulan)
    {
        $data = Penyaluran::with(['permohonan.adminDesa', 'detailPenyaluran.penerimaBantuan'])
            ->whereYear('tanggal', $tahun)
            ->whereMonth('tanggal', $bulan)
            ->orderBy('tanggal', 'desc')
            ->get();

        $totalPenyaluran = $data->count();
        $totalPenerima = $data->sum(function($penyaluran) {
            return $penyaluran->detailPenyaluran->count();
        });

        $viewData = [
            'title' => "Rekap Penyaluran Barang",
            'periode' => "$namaBulan $tahun",
            'data' => $data,
            'totalPenyaluran' => $totalPenyaluran,
            'totalPenerima' => $totalPenerima,
            'bulan' => $bulan,
            'tahun' => $tahun
        ];

        // Untuk sementara return view, nanti bisa diganti dengan PDF generation
        return view('bpbd.laporan.pdf.rekap_penyaluran', $viewData);
    }

    private function cetakRekapPenerima($bulan, $tahun, $namaBulan)
    {
        $data = DetailPenyaluran::with(['penyaluran', 'penerimaBantuan'])
            ->whereHas('penyaluran', function($query) use ($bulan, $tahun) {
                $query->whereYear('tanggal', $tahun)
                      ->whereMonth('tanggal', $bulan);
            })
            ->orderBy('created_at', 'desc')
            ->get();

        $totalPenerima = $data->count();

        // Group by desa
        $penerimaPerDesa = $data->groupBy(function($item) {
            return $item->penyaluran->permohonan->adminDesa->nama_desa ?? 'Tidak Diketahui';
        });

        $viewData = [
            'title' => "Rekap Penerima Bantuan",
            'periode' => "$namaBulan $tahun",
            'data' => $data,
            'totalPenerima' => $totalPenerima,
            'penerimaPerDesa' => $penerimaPerDesa,
            'bulan' => $bulan,
            'tahun' => $tahun
        ];

        // Untuk sementara return view, nanti bisa diganti dengan PDF generation
        return view('bpbd.laporan.pdf.rekap_penerima', $viewData);
    }

    private function cetakRekapBarang($bulan, $tahun, $namaBulan)
    {
        // Get semua barang dengan stok saat ini
        $barang = BarangBantuan::orderBy('nama_barang')->get();
        
        // Get barang masuk periode ini
        $barangMasuk = PenerimaanBarang::with(['detailPenerimaanBarang.barangBantuan'])
            ->whereYear('tanggal', $tahun)
            ->whereMonth('tanggal', $bulan)
            ->get();

        // Group barang masuk per jenis
        $rekapMasuk = [];
        $totalMasuk = 0;
        foreach ($barangMasuk as $penerimaan) {
            foreach ($penerimaan->detailPenerimaanBarang as $detail) {
                $namaBarang = $detail->barangBantuan->nama_barang;
                $jumlah = $detail->jumlah;
                
                if (!isset($rekapMasuk[$namaBarang])) {
                    $rekapMasuk[$namaBarang] = 0;
                }
                $rekapMasuk[$namaBarang] += $jumlah;
                $totalMasuk += $jumlah;
            }
        }

        // Get barang keluar periode ini
        $barangKeluar = DetailPenyaluran::with(['barangBantuan'])
            ->whereHas('penyaluran', function($query) use ($bulan, $tahun) {
                $query->whereYear('tanggal', $tahun)
                      ->whereMonth('tanggal', $bulan);
            })
            ->get();

        // Group barang keluar per jenis
        $rekapKeluar = [];
        $totalKeluar = 0;
        foreach ($barangKeluar as $detail) {
            $namaBarang = $detail->barangBantuan->nama_barang;
            $jumlah = $detail->jumlah ?? 1; // Asumsi 1 jika tidak ada field jumlah
            
            if (!isset($rekapKeluar[$namaBarang])) {
                $rekapKeluar[$namaBarang] = 0;
            }
            $rekapKeluar[$namaBarang] += $jumlah;
            $totalKeluar += $jumlah;
        }

        $viewData = [
            'title' => "Rekap Stok Barang Bantuan",
            'periode' => "$namaBulan $tahun",
            'barang' => $barang,
            'rekapMasuk' => $rekapMasuk,
            'rekapKeluar' => $rekapKeluar,
            'totalMasuk' => $totalMasuk,
            'totalKeluar' => $totalKeluar,
            'bulan' => $bulan,
            'tahun' => $tahun
        ];

        // Untuk sementara return view, nanti bisa diganti dengan PDF generation
        return view('bpbd.laporan.pdf.rekap_barang', $viewData);
    }

    private function getNamaBulan($bulan)
    {
        $namaBulan = [
            '01' => 'Januari',
            '02' => 'Februari',
            '03' => 'Maret',
            '04' => 'April',
            '05' => 'Mei',
            '06' => 'Juni',
            '07' => 'Juli',
            '08' => 'Agustus',
            '09' => 'September',
            '10' => 'Oktober',
            '11' => 'November',
            '12' => 'Desember'
        ];

        return $namaBulan[$bulan] ?? 'Tidak Diketahui';
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Permohonan;
use App\Models\Penyaluran;
use App\Models\DetailPenyaluran;
use App\Models\BarangBantuan;
use App\Models\PenerimaanBarang;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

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
            'jenis_laporan' => 'required|in:rekap_permohonan,rekap_penyaluran,rekap_penerima,rekap_barang'
        ]);

        $jenisLaporan = $request->jenis_laporan;
        
        // For rekap_barang, bulan and tahun are optional
        if ($jenisLaporan === 'rekap_barang') {
            $bulan = $request->bulan ?? null;
            $tahun = $request->tahun ?? null;
            $namaBulan = 'Semua Periode';
        } else {
            // For other reports, bulan and tahun are required
            $request->validate([
                'bulan' => 'required|string',
                'tahun' => 'required|string|digits:4'
            ]);
            
            $bulan = $request->bulan;
            $tahun = $request->tahun;
            $namaBulan = $this->getNamaBulan($bulan);
        }
        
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

        // Generate PDF
        $pdf = Pdf::loadView('bpbd.laporan.pdf.rekap_permohonan', $viewData);
        
        // Set paper orientation and size
        $pdf->setPaper('A4', 'landscape');
        
        // Stream the PDF to browser
        return $pdf->stream("rekap_permohonan_{$bulan}_{$tahun}.pdf");
    }

    private function cetakRekapPenyaluran($bulan, $tahun, $namaBulan)
    {
        $data = Penyaluran::with(['permohonan.adminDesa', 'detailPenyalurans.penerimaBantuan'])
            ->whereYear('tanggal', $tahun)
            ->whereMonth('tanggal', $bulan)
            ->orderBy('tanggal', 'desc')
            ->get();

        $totalPenyaluran = $data->count();
        $totalPenerima = $data->sum(function($penyaluran) {
            return $penyaluran->detailPenyalurans->count();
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

        // Generate PDF
        $pdf = Pdf::loadView('bpbd.laporan.pdf.rekap_penyaluran', $viewData);
        
        // Set paper orientation and size
        $pdf->setPaper('A4', 'landscape');
        
        // Stream the PDF to browser
        return $pdf->stream("rekap_penyaluran_{$bulan}_{$tahun}.pdf");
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
            return $item->penyaluran->permohonan->adminDesa->desa ?? 'Tidak Diketahui';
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

        // Generate PDF
        $pdf = Pdf::loadView('bpbd.laporan.pdf.rekap_penerima', $viewData);
        
        // Set paper orientation and size
        $pdf->setPaper('A4', 'landscape');
        
        // Stream the PDF to browser
        return $pdf->stream("rekap_penerima_{$bulan}_{$tahun}.pdf");
    }

    private function cetakRekapBarang($bulan, $tahun, $namaBulan)
    {
        // Get semua barang dari table barang_bantuans
        $barang = BarangBantuan::orderBy('nama_barang')->get();

        $viewData = [
            'title' => "Rekap Barang Bantuan",
            'periode' => "Semua Data",
            'barang' => $barang
        ];

        // Generate PDF
        $pdf = Pdf::loadView('bpbd.laporan.pdf.rekap_barang', $viewData);
        
        // Set paper orientation and size
        $pdf->setPaper('A4', 'landscape');
        
        // Stream PDF to browser
        return $pdf->stream("rekap_barang.pdf");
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

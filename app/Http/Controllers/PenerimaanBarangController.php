<?php

namespace App\Http\Controllers;

use App\Models\PenerimaanBarang;
use App\Models\DetailPenerimaanBarang;
use App\Models\BarangBantuan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PenerimaanBarangController extends Controller
{
    public function index(Request $request)
    {
        $query = PenerimaanBarang::with(['detailPenerimaanBarangs.barangBantuan']);

        // Filter by status
        if ($request->has('status') && $request->status) {
            $query->byStatus($request->status);
        }

        // Filter by tanggal
        if ($request->has('start_date') && $request->start_date) {
            $startDate = $request->start_date;
            $endDate = $request->end_date ?? $startDate;
            $query->byTanggal($startDate, $endDate);
        }

        $penerimaanBarangs = $query->latest()->paginate(10);

        return view('bpbd.penerimaan.index', compact('penerimaanBarangs'));
    }

    public function create()
    {
        // Generate nomor dokumen otomatis
        $nomorDokumen = 'PB-' . date('Ymd') . '-' . str_pad(PenerimaanBarang::count() + 1, 4, '0', STR_PAD_LEFT);
        $barangBantuans = BarangBantuan::all();

        return view('bpbd.penerimaan.create', compact('nomorDokumen', 'barangBantuans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal_penerimaan' => 'required|date',
            'nomor_dokumen' => 'required|string|unique:penerimaan_barangs,nomor_dokumen',
            'keterangan' => 'nullable|string',
            'barang_id' => 'required|array',
            'barang_id.*' => 'required|exists:barang_bantuans,id',
            'jumlah_diterima' => 'required|array',
            'jumlah_diterima.*' => 'required|integer|min:1',
            'tanggal_kadaluarsa' => 'required|array',
            'tanggal_kadaluarsa.*' => 'required|date|after:today',
            'kondisi_barang' => 'required|array',
            'kondisi_barang.*' => 'required|in:baik,rusak_ringan,rusak_berat',
            'keterangan_barang' => 'nullable|array',
            'keterangan_barang.*' => 'nullable|string',
            'harga' => 'required|array',
            'harga.*' => 'required|numeric|min:0',
        ]);

        try {
            DB::beginTransaction();

            // Create penerimaan barang
            $penerimaanBarang = PenerimaanBarang::create([
                'tanggal_penerimaan' => $request->tanggal_penerimaan,
                'nomor_dokumen' => $request->nomor_dokumen,
                'keterangan' => $request->keterangan,
                'status' => 'lengkap', // Always complete since it's standalone
                'total_diterima' => 0,
            ]);

            $totalDiterima = 0;

            // Create detail penerimaan barang
            foreach ($request->barang_id as $index => $barangId) {
                $barang = BarangBantuan::findOrFail($barangId);
                $harga = $request->harga[$index];
                $jumlah = $request->jumlah_diterima[$index];
                $subtotal = $harga * $jumlah;

                $detailPenerimaan = DetailPenerimaanBarang::create([
                    'penerimaan_barang_id' => $penerimaanBarang->id,
                    'barang_bantuan_id' => $barangId,
                    'jumlah_diterima' => $jumlah,
                    'tanggal_kadaluarsa' => $request->tanggal_kadaluarsa[$index],
                    'kondisi_barang' => $request->kondisi_barang[$index],
                    'keterangan_barang' => $request->keterangan_barang[$index] ?? null,
                    'harga' => $harga,
                    'subtotal' => $subtotal,
                ]);

                $totalDiterima += $subtotal;
            }

            // Update total
            $penerimaanBarang->update([
                'total_diterima' => $totalDiterima,
            ]);

            DB::commit();

            return redirect()
                ->route('bpbd.penerimaan-barang.show', $penerimaanBarang->id)
                ->with('success', 'Penerimaan barang berhasil disimpan!');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        $penerimaanBarang = PenerimaanBarang::with([
            'detailPenerimaanBarangs.barangBantuan'
        ])->findOrFail($id);

        return view('bpbd.penerimaan.show', compact('penerimaanBarang'));
    }

    public function edit($id)
    {
        $penerimaanBarang = PenerimaanBarang::with([
            'detailPenerimaanBarangs.barangBantuan'
        ])->findOrFail($id);
        $barangBantuans = BarangBantuan::all();

        return view('bpbd.penerimaan.edit', compact('penerimaanBarang', 'barangBantuans'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'tanggal_penerimaan' => 'required|date',
            'nomor_dokumen' => 'required|string|unique:penerimaan_barangs,nomor_dokumen,' . $id,
            'keterangan' => 'nullable|string',
            'detail_id' => 'required|array',
            'detail_id.*' => 'required|exists:detail_penerimaan_barangs,id',
            'jumlah_diterima' => 'required|array',
            'jumlah_diterima.*' => 'required|integer|min:1',
            'tanggal_kadaluarsa' => 'required|array',
            'tanggal_kadaluarsa.*' => 'required|date|after:today',
            'kondisi_barang' => 'required|array',
            'kondisi_barang.*' => 'required|in:baik,rusak_ringan,rusak_berat',
            'keterangan_barang' => 'nullable|array',
            'keterangan_barang.*' => 'nullable|string',
            'harga' => 'required|array',
            'harga.*' => 'required|numeric|min:0',
        ]);

        try {
            DB::beginTransaction();

            $penerimaanBarang = PenerimaanBarang::findOrFail($id);

            // Update penerimaan barang
            $penerimaanBarang->update([
                'tanggal_penerimaan' => $request->tanggal_penerimaan,
                'nomor_dokumen' => $request->nomor_dokumen,
                'keterangan' => $request->keterangan,
            ]);

            $totalDiterima = 0;

            // Update detail penerimaan barang
            foreach ($request->detail_id as $index => $detailId) {
                $detailPenerimaan = DetailPenerimaanBarang::findOrFail($detailId);
                $harga = $request->harga[$index];
                $jumlah = $request->jumlah_diterima[$index];
                $subtotal = $harga * $jumlah;

                $detailPenerimaan->update([
                    'jumlah_diterima' => $jumlah,
                    'tanggal_kadaluarsa' => $request->tanggal_kadaluarsa[$index],
                    'kondisi_barang' => $request->kondisi_barang[$index],
                    'keterangan_barang' => $request->keterangan_barang[$index] ?? null,
                    'harga' => $harga,
                    'subtotal' => $subtotal,
                ]);

                $totalDiterima += $subtotal;
            }

            // Update total
            $penerimaanBarang->update([
                'total_diterima' => $totalDiterima,
            ]);

            DB::commit();

            return redirect()
                ->route('bpbd.penerimaan-barang.show', $penerimaanBarang->id)
                ->with('success', 'Penerimaan barang berhasil diperbarui!');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            DB::beginTransaction();

            $penerimaanBarang = PenerimaanBarang::findOrFail($id);
            $penerimaanBarang->detailPenerimaanBarangs()->delete();
            $penerimaanBarang->delete();

            DB::commit();

            return redirect()
                ->route('bpbd.penerimaan-barang.index')
                ->with('success', 'Penerimaan barang berhasil dihapus!');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()
                ->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}

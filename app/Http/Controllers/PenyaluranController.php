<?php

namespace App\Http\Controllers;

use App\Models\Penyaluran;
use App\Models\DetailPenyaluran;
use App\Models\Permohonan;
use App\Models\BarangBantuan;
use App\Models\PenerimaBantuan;
use Illuminate\Http\Request;

class PenyaluranController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Penyaluran::with(['permohonan.adminDesa', 'detailPenyalurans.barangBantuan', 'detailPenyalurans.penerimaBantuan']);

        // Search by nomor
        if ($request->has('search') && $request->search) {
            $query->where('nomor', 'like', '%' . $request->search . '%');
        }

        // Filter by tanggal
        if ($request->has('tanggal_awal') && $request->tanggal_awal) {
            $query->whereDate('tanggal', '>=', $request->tanggal_awal);
        }
        if ($request->has('tanggal_akhir') && $request->tanggal_akhir) {
            $query->whereDate('tanggal', '<=', $request->tanggal_akhir);
        }

        // Filter by desa
        if ($request->has('desa') && $request->desa) {
            $query->whereHas('permohonan.adminDesa', function($q) use ($request) {
                $q->where('desa', $request->desa);
            });
        }

        $penyalurans = $query->orderBy('tanggal', 'desc')->paginate(10);
        $adminDesas = \App\Models\AdminDesa::distinct('desa')->pluck('desa', 'desa');

        return view('bpbd.penyaluran.index', compact('penyalurans', 'adminDesas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $permohonans = Permohonan::with('adminDesa')->get();
        $barangBantuans = BarangBantuan::all();
        $penerimaBantuans = PenerimaBantuan::all();

        return view('bpbd.penyaluran.create', compact('permohonans', 'barangBantuans', 'penerimaBantuans'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nomor' => 'required|string|unique:penyalurans,nomor',
            'tanggal' => 'required|date',
            'permohonan_id' => 'required|exists:permohonans,id',
            'barang_bantuan_id' => 'required|array',
            'barang_bantuan_id.*' => 'exists:barang_bantuans,id',
            'jumlah' => 'required|array',
            'jumlah.*' => 'required|integer|min:1',
            'penerima_bantuan_id' => 'required|array',
            'penerima_bantuan_id.*' => 'exists:penerima_bantuans,id',
        ]);

        // Generate nomor otomatis jika tidak diisi
        if (!$request->filled('nomor')) {
            $lastPenyaluran = Penyaluran::latest()->first();
            $lastNumber = $lastPenyaluran ? intval(substr($lastPenyaluran->nomor, -4)) : 0;
            $nomor = 'PSN-' . date('Ymd') . '-' . str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $nomor = $request->nomor;
        }

        $penyaluran = Penyaluran::create([
            'nomor' => $nomor,
            'tanggal' => $request->tanggal,
            'permohonan_id' => $request->permohonan_id,
        ]);

        // Save detail penyaluran
        foreach ($request->barang_bantuan_id as $index => $barangId) {
            DetailPenyaluran::create([
                'penyaluran_id' => $penyaluran->id,
                'barang_bantuan_id' => $barangId,
                'jumlah' => $request->jumlah[$index],
                'penerima_bantuan_id' => $request->penerima_bantuan_id[$index],
            ]);

            // Update stok barang
            $barang = BarangBantuan::find($barangId);
            $barang->stok -= $request->jumlah[$index];
            $barang->save();
        }

        return redirect()->route('penyaluran.index')
            ->with('success', 'Data penyaluran berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Penyaluran $penyaluran)
    {
        $penyaluran->load(['permohonan.adminDesa', 'detailPenyalurans.barangBantuan', 'detailPenyalurans.penerimaBantuan']);
        
        return view('bpbd.penyaluran.show', compact('penyaluran'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Penyaluran $penyaluran)
    {
        $penyaluran->load(['detailPenyalurans']);
        $permohonans = Permohonan::with('adminDesa')->get();
        $barangBantuans = BarangBantuan::all();
        $penerimaBantuans = PenerimaBantuan::all();

        return view('bpbd.penyaluran.edit', compact('penyaluran', 'permohonans', 'barangBantuans', 'penerimaBantuans'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Penyaluran $penyaluran)
    {
        $request->validate([
            'nomor' => 'required|string|unique:penyalurans,nomor,' . $penyaluran->id,
            'tanggal' => 'required|date',
            'permohonan_id' => 'required|exists:permohonans,id',
            'barang_bantuan_id' => 'required|array',
            'barang_bantuan_id.*' => 'exists:barang_bantuans,id',
            'jumlah' => 'required|array',
            'jumlah.*' => 'required|integer|min:1',
            'penerima_bantuan_id' => 'required|array',
            'penerima_bantuan_id.*' => 'exists:penerima_bantuans,id',
        ]);

        // Kembalikan stok lama
        foreach ($penyaluran->detailPenyalurans as $detail) {
            $barang = BarangBantuan::find($detail->barang_bantuan_id);
            $barang->stok += $detail->jumlah;
            $barang->save();
        }

        // Update penyaluran
        $penyaluran->update([
            'nomor' => $request->nomor,
            'tanggal' => $request->tanggal,
            'permohonan_id' => $request->permohonan_id,
        ]);

        // Hapus detail lama
        $penyaluran->detailPenyalurans()->delete();

        // Simpan detail baru
        foreach ($request->barang_bantuan_id as $index => $barangId) {
            DetailPenyaluran::create([
                'penyaluran_id' => $penyaluran->id,
                'barang_bantuan_id' => $barangId,
                'jumlah' => $request->jumlah[$index],
                'penerima_bantuan_id' => $request->penerima_bantuan_id[$index],
            ]);

            // Kurangi stok barang
            $barang = BarangBantuan::find($barangId);
            $barang->stok -= $request->jumlah[$index];
            $barang->save();
        }

        return redirect()->route('penyaluran.index')
            ->with('success', 'Data penyaluran berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Penyaluran $penyaluran)
    {
        // Kembalikan stok
        foreach ($penyaluran->detailPenyalurans as $detail) {
            $barang = BarangBantuan::find($detail->barang_bantuan_id);
            $barang->stok += $detail->jumlah;
            $barang->save();
        }

        // Hapus detail dan penyaluran
        $penyaluran->detailPenyalurans()->delete();
        $penyaluran->delete();

        return redirect()->route('penyaluran.index')
            ->with('success', 'Data penyaluran berhasil dihapus');
    }

    /**
     * Display a listing of penyaluran for admin desa (read-only with search).
     */
    public function adminDesaIndex(Request $request)
    {
        // Get current admin desa user
        $user = auth()->user();
        $adminDesa = $user->adminDesa;
        
        $query = Penyaluran::with(['permohonan.adminDesa', 'detailPenyalurans.barangBantuan', 'detailPenyalurans.penerimaBantuan'])
            ->whereHas('permohonan', function($q) use ($adminDesa) {
                $q->where('admin_desa_id', $adminDesa->id);
            });

        // Search by nomor
        if ($request->has('search') && $request->search) {
            $query->where('nomor', 'like', '%' . $request->search . '%');
        }

        // Filter by tanggal
        if ($request->has('tanggal_awal') && $request->tanggal_awal) {
            $query->whereDate('tanggal', '>=', $request->tanggal_awal);
        }
        if ($request->has('tanggal_akhir') && $request->tanggal_akhir) {
            $query->whereDate('tanggal', '<=', $request->tanggal_akhir);
        }

        $penyalurans = $query->orderBy('tanggal', 'desc')->paginate(10);

        return view('admin_desa.penyaluran.index', compact('penyalurans'));
    }

    /**
     * Display the specified penyaluran for admin desa.
     */
    public function adminDesaShow(Penyaluran $penyaluran)
    {
        // Check if this penyaluran belongs to current admin desa
        $user = auth()->user();
        $adminDesa = $user->adminDesa;
        if (!$penyaluran->permohonan || $penyaluran->permohonan->admin_desa_id !== $adminDesa->id) {
            abort(403, 'Unauthorized action.');
        }

        $penyaluran->load(['permohonan.adminDesa', 'detailPenyalurans.barangBantuan', 'detailPenyalurans.penerimaBantuan']);
        
        return view('admin_desa.penyaluran.show', compact('penyaluran'));
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Penyaluran;
use App\Models\DetailPenyaluran;
use Illuminate\Http\Request;

class KabidKedlogPenyaluranController extends Controller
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

        return view('kabid_kedlog.penyaluran.index', compact('penyalurans', 'adminDesas'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Penyaluran $penyaluran)
    {
        $penyaluran->load(['permohonan.adminDesa', 'detailPenyalurans.barangBantuan', 'detailPenyalurans.penerimaBantuan']);
        
        return view('kabid_kedlog.penyaluran.show', compact('penyaluran'));
    }
}

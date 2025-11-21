<?php

namespace App\Http\Controllers;

use App\Models\Permohonan;
use App\Models\AdminDesa;
use Illuminate\Http\Request;

class KabidKedlogPermohonanController extends Controller
{
    public function index(Request $request)
    {
        $query = Permohonan::with('adminDesa');

        // Pencarian berdasarkan jumlah KK atau jiwa
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('jumlah_KK', 'like', '%' . $search . '%')
                  ->orWhere('jumlah_jiwa', 'like', '%' . $search . '%');
            });
        }

        // Filter berdasarkan prioritas
        if ($request->has('prioritas') && $request->prioritas != '') {
            $query->where('prioritas_permohonan', $request->prioritas);
        }

        // Filter berdasarkan tanggal
        if ($request->has('tanggal_awal') && $request->tanggal_awal != '') {
            $query->whereDate('tanggal', '>=', $request->tanggal_awal);
        }

        if ($request->has('tanggal_akhir') && $request->tanggal_akhir != '') {
            $query->whereDate('tanggal', '<=', $request->tanggal_akhir);
        }

        $permohonans = $query->orderBy('tanggal', 'desc')->paginate(10);

        return view('kabid_kedlog.permohonan.index', compact('permohonans'));
    }

    public function show($id)
    {
        $permohonan = Permohonan::with('adminDesa')->findOrFail($id);
        return view('kabid_kedlog.permohonan.show', compact('permohonan'));
    }
}

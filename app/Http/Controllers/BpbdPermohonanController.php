<?php

namespace App\Http\Controllers;

use App\Models\Permohonan;
use Illuminate\Http\Request;

class BpbdPermohonanController extends Controller
{
    public function index(Request $request)
    {
        $query = Permohonan::with('adminDesa');

        // Pencarian berdasarkan nama desa
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->whereHas('adminDesa', function ($q) use ($search) {
                $q->where('nama', 'like', '%' . $search . '%');
            });
        }

        // Filter berdasarkan prioritas
        if ($request->has('prioritas') && !empty($request->prioritas)) {
            $query->where('prioritas_permohonan', $request->prioritas);
        }

        // Filter berdasarkan tanggal
        if ($request->has('tanggal_awal') && !empty($request->tanggal_awal)) {
            $query->whereDate('tanggal', '>=', $request->tanggal_awal);
        }

        if ($request->has('tanggal_akhir') && !empty($request->tanggal_akhir)) {
            $query->whereDate('tanggal', '<=', $request->tanggal_akhir);
        }

        $permohonans = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('bpbd.permohonan.index', compact('permohonans'));
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\DetailPenyaluran;
use App\Models\PenerimaBantuan;
use Illuminate\Http\Request;

class BpbdPenerimaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = DetailPenyaluran::with(['penyaluran.permohonan.adminDesa', 'penerimaBantuan'])
            ->select('detail_penyalurans.*', 'penyalurans.tanggal', 'penyalurans.nomor')
            ->join('penyalurans', 'detail_penyalurans.penyaluran_id', '=', 'penyalurans.id')
            ->join('penerima_bantuans', 'detail_penyalurans.penerima_bantuan_id', '=', 'penerima_bantuans.id')
            ->distinct();

        // Filter berdasarkan pencarian nama atau NIK
        if ($request->has('search') && !empty($request->search)) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('penerima_bantuans.nama', 'like', '%' . $searchTerm . '%')
                  ->orWhere('penerima_bantuans.nik', 'like', '%' . $searchTerm . '%')
                  ->orWhere('penerima_bantuans.no_kk', 'like', '%' . $searchTerm . '%');
            });
        }

        // Filter berdasarkan nomor penyaluran
        if ($request->has('nomor_penyaluran') && !empty($request->nomor_penyaluran)) {
            $query->where('penyalurans.nomor', 'like', '%' . $request->nomor_penyaluran . '%');
        }

        // Filter berdasarkan tanggal awal
        if ($request->has('tanggal_awal') && !empty($request->tanggal_awal)) {
            $query->whereDate('penyalurans.tanggal', '>=', $request->tanggal_awal);
        }

        // Filter berdasarkan tanggal akhir
        if ($request->has('tanggal_akhir') && !empty($request->tanggal_akhir)) {
            $query->whereDate('penyalurans.tanggal', '<=', $request->tanggal_akhir);
        }

        // Order by tanggal penyaluran terbaru
        $query->orderBy('penyalurans.tanggal', 'desc')
              ->orderBy('penyalurans.nomor', 'desc');

        $penerimas = $query->paginate(15);

        return view('bpbd.penerima.index', compact('penerimas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Method ini tidak digunakan untuk BPBD
        return redirect()->route('bpbd.penerima.index');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Method ini tidak digunakan untuk BPBD
        return redirect()->route('bpbd.penerima.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // Method ini tidak digunakan untuk BPBD
        return redirect()->route('bpbd.penerima.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        // Method ini tidak digunakan untuk BPBD
        return redirect()->route('bpbd.penerima.index');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // Method ini tidak digunakan untuk BPBD
        return redirect()->route('bpbd.penerima.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // Method ini tidak digunakan untuk BPBD
        return redirect()->route('bpbd.penerima.index');
    }
}

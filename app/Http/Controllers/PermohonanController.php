<?php

namespace App\Http\Controllers;

use App\Models\Permohonan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PermohonanController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of resource.
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        // Get admin_desa_id for the current user
        $adminDesa = $user->adminDesa;

        if (!$adminDesa) {
            return redirect()->route('dashboard.admin_desa')->with('error', 'Admin Desa tidak ditemukan');
        }

        $query = Permohonan::where('admin_desa_id', $adminDesa->id);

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

        // Pencarian berdasarkan jumlah KK atau jumlah jiwa
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('jumlah_KK', 'like', '%' . $search . '%')
                  ->orWhere('jumlah_jiwa', 'like', '%' . $search . '%');
            });
        }

        $permohonans = $query->orderBy('tanggal', 'desc')->paginate(10);

        return view('admin_desa.permohonan.index', compact('permohonans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin_desa.permohonan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'jumlah_KK' => 'required|integer|min:1',
            'jumlah_jiwa' => 'required|integer|min:1',
            'prioritas_permohonan' => 'required|in:Rendah,Sedang,Tinggi,Sangat Tinggi',
            'lampiran_pendukung' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:2048',
        ]);

        $user = Auth::user();
        $adminDesa = $user->adminDesa;

        if (!$adminDesa) {
            return redirect()->back()->with('error', 'Admin Desa tidak ditemukan');
        }

        $data = $request->all();
        $data['admin_desa_id'] = $adminDesa->id;

        // Handle file upload
        if ($request->hasFile('lampiran_pendukung')) {
            $file = $request->file('lampiran_pendukung');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/lampiran'), $filename);
            $data['lampiran_pendukung'] = $filename;
        }

        Permohonan::create($data);

        return redirect()->route('admin_desa.permohonan.index')
            ->with('success', 'Permohonan bantuan berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Permohonan $permohonan)
    {
        // Check if the permohonan belongs to the current admin desa
        $user = Auth::user();
        $adminDesa = $user->adminDesa;
        
        if (!$adminDesa || $permohonan->admin_desa_id !== $adminDesa->id) {
            return redirect()->route('admin_desa.permohonan.index')->with('error', 'Anda tidak memiliki akses ke permohonan ini');
        }

        return view('admin_desa.permohonan.show', compact('permohonan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Permohonan $permohonan)
    {
        // Check if the permohonan belongs to the current admin desa
        $user = Auth::user();
        $adminDesa = $user->adminDesa;

        if (!$adminDesa || $permohonan->admin_desa_id !== $adminDesa->id) {
            return redirect()->route('admin_desa.permohonan.index')->with('error', 'Anda tidak memiliki akses ke permohonan ini');
        }

        return view('admin_desa.permohonan.edit', compact('permohonan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Permohonan $permohonan)
    {
        // Check if the permohonan belongs to the current admin desa
        $user = Auth::user();
        $adminDesa = $user->adminDesa;

        if (!$adminDesa || $permohonan->admin_desa_id !== $adminDesa->id) {
            return redirect()->route('admin_desa.permohonan.index')->with('error', 'Anda tidak memiliki akses ke permohonan ini');
        }

        $request->validate([
            'tanggal' => 'required|date',
            'jumlah_KK' => 'required|integer|min:1',
            'jumlah_jiwa' => 'required|integer|min:1',
            'prioritas_permohonan' => 'required|in:Rendah,Sedang,Tinggi,Sangat Tinggi',
            'lampiran_pendukung' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:2048',
        ]);

        $data = $request->all();

        // Handle file upload
        if ($request->hasFile('lampiran_pendukung')) {
            // Delete old file if exists
            if ($permohonan->lampiran_pendukung) {
                $oldFilePath = public_path('uploads/lampiran/' . $permohonan->lampiran_pendukung);
                if (file_exists($oldFilePath)) {
                    unlink($oldFilePath);
                }
            }

            $file = $request->file('lampiran_pendukung');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/lampiran'), $filename);
            $data['lampiran_pendukung'] = $filename;
        }

        $permohonan->update($data);

        return redirect()->route('admin_desa.permohonan.index')
            ->with('success', 'Permohonan bantuan berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Permohonan $permohonan)
    {
        // Check if the permohonan belongs to the current admin desa
        $user = Auth::user();
        $adminDesa = $user->adminDesa;

        if (!$adminDesa || $permohonan->admin_desa_id !== $adminDesa->id) {
            return redirect()->route('admin_desa.permohonan.index')->with('error', 'Anda tidak memiliki akses ke permohonan ini');
        }

        // Delete file if exists
        if ($permohonan->lampiran_pendukung) {
            $filePath = public_path('uploads/lampiran/' . $permohonan->lampiran_pendukung);
            if (file_exists($filePath)) {
                unlink($filePath);
            }
        }

        $permohonan->delete();

        return redirect()->route('admin_desa.permohonan.index')
            ->with('success', 'Permohonan bantuan berhasil dihapus');
    }
}

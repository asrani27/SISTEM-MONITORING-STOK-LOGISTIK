<?php

namespace App\Http\Controllers;

use App\Models\PenerimaBantuan;
use Illuminate\Http\Request;

class PenerimaBantuanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $penerimaBantuans = PenerimaBantuan::latest()->paginate(10);
        return view('admin_desa.penerima.index', compact('penerimaBantuans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin_desa.penerima.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'no_kk' => 'required|string|unique:penerima_bantuans,no_kk',
            'nik' => 'required|string|unique:penerima_bantuans,nik|regex:/^[0-9]{16}$/',
            'alamat' => 'required|string',
            'telp' => 'nullable|string|max:15',
        ]);

        PenerimaBantuan::create($request->all());

        return redirect()->route('admin_desa.penerima.index')
            ->with('success', 'Data penerima bantuan berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $penerimaBantuan = PenerimaBantuan::findOrFail($id);
        return view('admin_desa.penerima.show', compact('penerimaBantuan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $penerimaBantuan = PenerimaBantuan::findOrFail($id);
        return view('admin_desa.penerima.edit', compact('penerimaBantuan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $penerimaBantuan = PenerimaBantuan::findOrFail($id);

        $request->validate([
            'nama' => 'required|string|max:255',
            'no_kk' => 'required|string|unique:penerima_bantuans,no_kk,' . $penerimaBantuan->id,
            'nik' => 'required|string|unique:penerima_bantuans,nik,' . $penerimaBantuan->id . '|regex:/^[0-9]{16}$/',
            'alamat' => 'required|string',
            'telp' => 'nullable|string|max:15',
        ]);

        $penerimaBantuan->update($request->all());

        return redirect()->route('admin_desa.penerima.index')
            ->with('success', 'Data penerima bantuan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $penerimaBantuan = PenerimaBantuan::findOrFail($id);
        $penerimaBantuan->delete();

        return redirect()->route('admin_desa.penerima.index')
            ->with('success', 'Data penerima bantuan berhasil dihapus.');
    }
}

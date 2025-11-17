<?php

namespace App\Http\Controllers;

use App\Models\BarangBantuan;
use Illuminate\Http\Request;

class BarangBantuanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $barangBantuans = BarangBantuan::orderBy('nama_barang')->paginate(10);
        return view('bpbd.barang.index', compact('barangBantuans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('bpbd.barang.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'satuan' => 'required|string|max:50',
            'stok' => 'required|integer|min:0',
            'harga' => 'required|numeric|min:0',
            'deskripsi' => 'nullable|string|max:1000',
        ]);

        BarangBantuan::create($request->all());

        return redirect()->route('bpbd.barang.index')
            ->with('success', 'Barang bantuan berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(BarangBantuan $barang)
    {
        return view('bpbd.barang.show', compact('barang'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(BarangBantuan $barang)
    {
        return view('bpbd.barang.edit', compact('barang'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, BarangBantuan $barang)
    {
        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'satuan' => 'required|string|max:50',
            'stok' => 'required|integer|min:0',
            'harga' => 'required|numeric|min:0',
            'deskripsi' => 'nullable|string|max:1000',
        ]);

        $barang->update($request->all());

        return redirect()->route('bpbd.barang.index')
            ->with('success', 'Barang bantuan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(BarangBantuan $barang)
    {
        $barang->delete();

        return redirect()->route('bpbd.barang.index')
            ->with('success', 'Barang bantuan berhasil dihapus.');
    }
}

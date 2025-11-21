<?php

namespace App\Http\Controllers;

use App\Models\PenerimaBantuan;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Builder;

class KabidKedlogPenerimaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->get('search');
        
        $penerimaBantuans = PenerimaBantuan::when($search, function (Builder $query, string $search) {
                $query->where('nama', 'like', "%{$search}%")
                      ->orWhere('nik', 'like', "%{$search}%")
                      ->orWhere('alamat', 'like', "%{$search}%")
                      ->orWhere('no_kk', 'like', "%{$search}%");
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('kabid_kedlog.penerima.index', compact('penerimaBantuans'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $penerimaBantuan = PenerimaBantuan::findOrFail($id);
        
        return view('kabid_kedlog.penerima.show', compact('penerimaBantuan'));
    }
}

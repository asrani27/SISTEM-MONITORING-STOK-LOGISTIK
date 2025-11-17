<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BarangBantuan extends Model
{
    protected $fillable = [
        'nama_barang',
        'satuan',
        'stok',
        'harga',
        'deskripsi',
    ];

    /**
     * Get the detail penyalurans for the barang bantuan.
     */
    public function detailPenyalurans()
    {
        return $this->hasMany(DetailPenyaluran::class);
    }
}

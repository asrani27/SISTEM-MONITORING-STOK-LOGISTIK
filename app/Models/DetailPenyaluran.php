<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailPenyaluran extends Model
{
    use HasFactory;

    protected $fillable = [
        'penyaluran_id',
        'barang_bantuan_id',
        'jumlah',
        'penerima_bantuan_id',
    ];

    /**
     * Get the penyaluran that owns the detail penyaluran.
     */
    public function penyaluran()
    {
        return $this->belongsTo(Penyaluran::class);
    }

    /**
     * Get the barang bantuan that owns the detail penyaluran.
     */
    public function barangBantuan()
    {
        return $this->belongsTo(BarangBantuan::class);
    }

    /**
     * Get the penerima bantuan that owns the detail penyaluran.
     */
    public function penerimaBantuan()
    {
        return $this->belongsTo(PenerimaBantuan::class);
    }
}

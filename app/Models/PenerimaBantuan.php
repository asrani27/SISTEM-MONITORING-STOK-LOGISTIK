<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PenerimaBantuan extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'no_kk',
        'nik',
        'alamat',
        'telp',
    ];

    /**
     * Get the detail penyalurans for the penerima bantuan.
     */
    public function detailPenyalurans()
    {
        return $this->hasMany(DetailPenyaluran::class);
    }
}

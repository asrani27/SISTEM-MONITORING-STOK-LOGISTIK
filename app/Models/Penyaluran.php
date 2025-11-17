<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penyaluran extends Model
{
    use HasFactory;

    protected $fillable = [
        'nomor',
        'tanggal',
        'permohonan_id',
    ];

    /**
     * The attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
        ];
    }

    /**
     * Get the permohonan that owns the penyaluran.
     */
    public function permohonan()
    {
        return $this->belongsTo(Permohonan::class);
    }

    /**
     * Get the detail penyalurans for the penyaluran.
     */
    public function detailPenyalurans()
    {
        return $this->hasMany(DetailPenyaluran::class);
    }
}

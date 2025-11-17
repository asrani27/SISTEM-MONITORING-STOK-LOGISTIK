<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Permohonan extends Model
{
    use HasFactory;

    protected $fillable = [
        'tanggal',
        'jumlah_KK',
        'jumlah_jiwa',
        'prioritas_permohonan',
        'lampiran_pendukung',
        'admin_desa_id',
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
     * Get the admin desa that owns the permohonan.
     */
    public function adminDesa()
    {
        return $this->belongsTo(AdminDesa::class);
    }

    /**
     * Get the penyalurans for the permohonan.
     */
    public function penyalurans()
    {
        return $this->hasMany(Penyaluran::class);
    }
}

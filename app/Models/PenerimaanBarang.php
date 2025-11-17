<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PenerimaanBarang extends Model
{
    use HasFactory;

    protected $fillable = [
        'tanggal_penerimaan',
        'nomor_dokumen',
        'keterangan',
        'status',
        'total_diterima',
    ];

    protected $casts = [
        'tanggal_penerimaan' => 'date',
        'total_diterima' => 'decimal:2',
    ];

    // Relationships
    public function detailPenerimaanBarangs()
    {
        return $this->hasMany(DetailPenerimaanBarang::class);
    }

    // Accessors
    public function getTanggalPenerimaanFormattedAttribute()
    {
        return $this->tanggal_penerimaan->format('d/m/Y');
    }

    public function getFormattedTotalDiterimaAttribute()
    {
        return 'Rp ' . number_format($this->total_diterima, 2, ',', '.');
    }

    public function getStatusBadgeAttribute()
    {
        $badges = [
            'sebagian' => '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                            <i class="fas fa-exclamation-triangle mr-1"></i>
                            Sebagian
                          </span>',
            'lengkap' => '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                           <i class="fas fa-check-circle mr-1"></i>
                           Lengkap
                         </span>',
        ];

        return $badges[$this->status] ?? '';
    }

    // Scopes
    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopeByTanggal($query, $startDate, $endDate)
    {
        return $query->whereBetween('tanggal_penerimaan', [$startDate, $endDate]);
    }
}

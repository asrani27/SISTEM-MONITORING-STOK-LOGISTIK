<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailPenerimaanBarang extends Model
{
    use HasFactory;

    protected $fillable = [
        'penerimaan_barang_id',
        'barang_bantuan_id',
        'jumlah_diterima',
        'tanggal_kadaluarsa',
        'kondisi_barang',
        'keterangan_barang',
        'harga',
        'subtotal',
    ];

    protected $casts = [
        'tanggal_kadaluarsa' => 'date',
        'harga' => 'decimal:2',
        'subtotal' => 'decimal:2',
    ];

    // Relationships
    public function penerimaanBarang()
    {
        return $this->belongsTo(PenerimaanBarang::class);
    }

    public function barangBantuan()
    {
        return $this->belongsTo(BarangBantuan::class);
    }

    // Accessors
    public function getTanggalKadaluarsaFormattedAttribute()
    {
        return $this->tanggal_kadaluarsa->format('d/m/Y');
    }

    public function getFormattedHargaAttribute()
    {
        return 'Rp ' . number_format($this->harga, 2, ',', '.');
    }

    public function getFormattedSubtotalAttribute()
    {
        return 'Rp ' . number_format($this->subtotal, 2, ',', '.');
    }

    public function getKondisiBadgeAttribute()
    {
        $badges = [
            'baik' => '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                        <i class="fas fa-check-circle mr-1"></i>
                        Baik
                      </span>',
            'rusak_ringan' => '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                <i class="fas fa-exclamation-triangle mr-1"></i>
                                Rusak Ringan
                              </span>',
            'rusak_berat' => '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                               <i class="fas fa-times-circle mr-1"></i>
                               Rusak Berat
                             </span>',
        ];

        return $badges[$this->kondisi_barang] ?? '';
    }

    public function getKadaluarsaStatusAttribute()
    {
        $today = now()->startOfDay();
        $kadaluarsa = $this->tanggal_kadaluarsa->startOfDay();
        $diffDays = $kadaluarsa->diffInDays($today, false);

        if ($diffDays > 0) {
            return '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                      <i class="fas fa-exclamation-triangle mr-1"></i>
                      Kadaluarsa
                    </span>';
        } elseif ($diffDays >= -30) {
            $daysLeft = abs($diffDays);
            return '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                      <i class="fas fa-clock mr-1"></i>
                      ' . $daysLeft . ' hari lagi
                    </span>';
        } else {
            return '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                      <i class="fas fa-check-circle mr-1"></i>
                      Aman
                    </span>';
        }
    }

    // Scopes
    public function scopeByBarang($query, $barangId)
    {
        return $query->where('barang_bantuan_id', $barangId);
    }

    public function scopeByKondisi($query, $kondisi)
    {
        return $query->where('kondisi_barang', $kondisi);
    }

    public function scopeByKadaluarsa($query, $date)
    {
        return $query->where('tanggal_kadaluarsa', '<=', $date);
    }
}

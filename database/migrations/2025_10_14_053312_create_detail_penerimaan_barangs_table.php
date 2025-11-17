<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('detail_penerimaan_barangs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('penerimaan_barang_id')->constrained('penerimaan_barangs')->onDelete('cascade');
            $table->foreignId('detail_pesanan_barang_id')->constrained('detail_pesanan_barangs')->onDelete('cascade');
            $table->foreignId('barang_bantuan_id')->constrained('barang_bantuans')->onDelete('cascade');
            $table->integer('jumlah_diterima');
            $table->date('tanggal_kadaluarsa');
            $table->enum('kondisi_barang', ['baik', 'rusak_ringan', 'rusak_berat'])->default('baik');
            $table->text('keterangan_barang')->nullable();
            $table->decimal('harga', 15, 2);
            $table->decimal('subtotal', 15, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_penerimaan_barangs');
    }
};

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
        Schema::dropIfExists('detail_pesanan_barangs');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Recreate the detail_pesanan_barangs table
        Schema::create('detail_pesanan_barangs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pesanan_barang_id')->constrained('pesanan_barangs')->onDelete('cascade');
            $table->foreignId('barang_bantuan_id')->constrained('barang_bantuans')->onDelete('cascade');
            $table->integer('jumlah');
            $table->decimal('harga', 15, 2);
            $table->decimal('subtotal', 15, 2);
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }
};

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
        Schema::create('penerimaan_barangs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pesanan_barang_id')->constrained('pesanan_barangs')->onDelete('cascade');
            $table->date('tanggal_penerimaan');
            $table->string('nomor_dokumen')->unique();
            $table->text('keterangan')->nullable();
            $table->enum('status', ['sebagian', 'lengkap'])->default('sebagian');
            $table->decimal('total_diterima', 15, 2)->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penerimaan_barangs');
    }
};

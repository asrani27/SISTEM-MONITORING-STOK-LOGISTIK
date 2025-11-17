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
        Schema::table('detail_penerimaan_barangs', function (Blueprint $table) {
            $table->dropForeign(['detail_pesanan_barang_id']);
            $table->dropColumn('detail_pesanan_barang_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('detail_penerimaan_barangs', function (Blueprint $table) {
            $table->foreignId('detail_pesanan_barang_id')->nullable()->constrained('detail_pesanan_barangs')->onDelete('cascade');
        });
    }
};

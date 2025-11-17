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
        Schema::create('permohonans', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');
            $table->integer('jumlah_KK');
            $table->integer('jumlah_jiwa');
            $table->string('prioritas_permohonan');
            $table->string('lampiran_pendukung')->nullable();
            $table->foreignId('admin_desa_id')->constrained('admin_desa')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('permohonans');
    }
};

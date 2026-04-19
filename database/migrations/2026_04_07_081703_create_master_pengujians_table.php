<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('master_pengujians', function (Blueprint $table) {
            $table->id();
            $table->string('kategori')->default('Pra Uji');
            // 'Pra Uji' atau 'Uji Teknis'
            $table->string('nama_pengujian');
            // contoh: Emisi, Kaca Film, Rem
            $table->string('parameter_detail')->nullable();
            // contoh: CO, HC, Opasitas, Depan & Belakang
            $table->float('batas_minimum')->nullable();
            $table->float('batas_maksimum')->nullable();
            $table->string('satuan')->nullable();
            // %, dB, mm, mm/m, cd, ppm
            $table->string('kategori_kendaraan')->nullable();
            // penumpang, barang/bus
            $table->string('bahan_bakar')->nullable();
            // bensin, diesel
            $table->year('tahun_dari')->nullable();
            $table->year('tahun_sampai')->nullable();
            $table->text('keterangan')->nullable();
            $table->integer('urutan')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('master_pengujians');
    }
};

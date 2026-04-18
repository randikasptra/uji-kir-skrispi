<?php
// database/migrations/xxxx_create_master_pengujians_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('master_pengujians', function (Blueprint $table) {
            $table->id();

            $table->string('nama_pengujian'); // contoh: Emisi, Kaca Film, Rem

            $table->string('parameter_detail')->nullable();
            // contoh: kaca depan, HC, CO, dll

            $table->float('batas_minimum')->nullable();
            $table->float('batas_maksimum')->nullable();

            $table->string('satuan')->nullable(); // %, dB, mm

            $table->string('kategori_kendaraan')->nullable();
            // penumpang, barang, bus

            $table->string('bahan_bakar')->nullable();
            // bensin, diesel

            $table->year('tahun_dari')->nullable();
            $table->year('tahun_sampai')->nullable();

            $table->text('keterangan')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('master_pengujians');
    }
};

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
            $table->string('nama_pengujian');
            $table->float('batas_minimum')->nullable();
            $table->string('satuan')->nullable();   // %, dB, mm, dll
            $table->string('keterangan')->nullable(); // info tambahan
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('master_pengujians');
    }
};
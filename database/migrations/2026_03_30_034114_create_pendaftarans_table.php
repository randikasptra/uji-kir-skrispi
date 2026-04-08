<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pendaftarans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kendaraan_id')->constrained()->cascadeOnDelete();
            $table->date('tanggal_daftar');
            $table->date('jadwal_uji')->nullable();      // Bisa diisi online, bisa null jika offline
            $table->enum('jalur', ['online', 'offline'])->default('online');
            $table->enum('status', ['menunggu', 'proses', 'lulus', 'tidak_lulus'])->default('menunggu');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pendaftarans');
    }
};

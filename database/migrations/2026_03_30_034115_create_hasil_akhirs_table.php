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
        Schema::create('hasil_akhirs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pendaftaran_id')->constrained()->cascadeOnDelete();
            $table->foreignId('kendaraan_id')->constrained()->cascadeOnDelete(); // tambah ini
            $table->foreignId('operator_id')->constrained('users')->cascadeOnDelete();
            $table->datetime('tanggal_uji');                                     // tambah ini
            $table->enum('hasil', ['lulus', 'tidak_lulus']);                     // ganti 'revisi' → 'tidak_lulus'
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hasil_akhirs');
    }
};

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
        // 8. create_ocr_logs_table.php ✏️ Perkaya kolom sesuai fitur skripsi
        Schema::create('ocr_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kendaraan_id')->nullable()->constrained()->nullOnDelete();
            $table->string('no_plat_terbaca')->nullable();   // hasil parse OCR
            $table->string('gambar');                         // path gambar input
            $table->text('hasil_teks');                       // raw teks dari OCR
            $table->float('confidence')->nullable();          // tingkat akurasi OCR (%)
            $table->enum('status', ['cocok', 'tidak_cocok', 'tidak_dikenal'])->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ocr_logs');
    }
};

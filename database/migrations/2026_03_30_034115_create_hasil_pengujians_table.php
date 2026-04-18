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
        // 6. create_hasil_pengujians_table.php ✏️ Ganti pengujian_id → master_pengujian_id
        Schema::create('hasil_pengujians', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pendaftaran_id')->constrained()->cascadeOnDelete();
            $table->foreignId('master_pengujian_id')->constrained('master_pengujians')->cascadeOnDelete();
            $table->float('nilai')->nullable();
            $table->text('keterangan')->nullable();
            $table->enum('status', ['lulus', 'tidak_lulus']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hasil_pengujians');
    }
};

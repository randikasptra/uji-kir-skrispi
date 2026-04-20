<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 4. create_pendaftarans_table.php ✏️ Tambah status disetujui/ditolak + catatan_admin
        Schema::create('pendaftarans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kendaraan_id')->constrained()->cascadeOnDelete();
            $table->date('tanggal_daftar');
            $table->date('jadwal_uji')->nullable();
            $table->enum('jalur', ['online', 'offline'])->default('online');
            $table->enum('status', [
                'menunggu',       // baru daftar
                'disetujui',      // admin approve dokumen
                'ditolak',        // admin tolak dokumen
                'proses',         // sedang antri/uji
                'lulus',          // hasil uji lulus
                'tidak_lulus',    // hasil uji tidak lulus
            ])->default('menunggu');
            $table->text('catatan_admin')->nullable();  // alasan tolak/approve
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pendaftarans');
    }
};

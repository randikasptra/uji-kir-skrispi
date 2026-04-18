<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 2. create_kendaraans_table.php ✏️ Gabungkan fotos langsung di sini
        Schema::create('kendaraans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('no_plat', 20);
            $table->unique(['no_plat', 'user_id']);
            $table->string('nama_pemilik');
            $table->text('alamat')->nullable();
            $table->string('merk');
            $table->string('jenis');
            $table->year('tahun');
            $table->enum('vehicle_type', ['baru', 'lama']);
            $table->json('fotos')->nullable();        // langsung di sini, hapus migration add_fotos
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kendaraans');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengajuan_izins', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained('siswas')->cascadeOnDelete();
            $table->string('jenis'); // izin | sakit
            $table->date('tanggal');
            $table->text('keterangan');
            $table->string('foto_surat')->nullable();
            $table->string('status')->default('menunggu'); // menunggu | disetujui | ditolak
            $table->foreignId('diputuskan_oleh')->nullable()->constrained('gurus')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengajuan_izins');
    }
};

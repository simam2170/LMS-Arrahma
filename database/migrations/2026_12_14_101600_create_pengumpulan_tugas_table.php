<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengumpulan_tugas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tugas_id')->constrained('tugas')->cascadeOnDelete();
            $table->foreignId('siswa_id')->constrained('siswas')->cascadeOnDelete();
            $table->unsignedTinyInteger('versi')->default(1);
            $table->string('jenis_berkas'); // dokumen | foto | kode | tautan
            $table->string('berkas')->nullable();
            $table->string('tautan')->nullable();
            $table->text('kode')->nullable();
            $table->text('catatan')->nullable();
            $table->dateTime('dikumpulkan_pada');
            $table->unsignedTinyInteger('nilai')->nullable();
            $table->text('umpan_balik')->nullable();
            $table->string('status')->default('menunggu'); // menunggu | dinilai | revisi
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengumpulan_tugas');
    }
};

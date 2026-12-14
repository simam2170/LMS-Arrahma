<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ujians', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengampu_kelas_id')->constrained('pengampu_kelas')->cascadeOnDelete();
            $table->string('nama');
            $table->string('jenis'); // kuis | pts | pas
            $table->dateTime('mulai_pada');
            $table->dateTime('selesai_pada');
            $table->unsignedSmallInteger('durasi_menit');
            $table->boolean('acak_soal')->default(true);
            $table->boolean('acak_jawaban')->default(true);
            $table->boolean('wajib_fullscreen')->default(true);
            $table->boolean('deteksi_pindah_tab')->default(true);
            $table->boolean('blokir_salin')->default(true);
            $table->string('status')->default('draf'); // draf | terbit | selesai
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ujians');
    }
};

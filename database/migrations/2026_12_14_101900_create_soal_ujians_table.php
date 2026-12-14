<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('soal_ujians', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mata_pelajaran_id')->constrained('mata_pelajarans')->cascadeOnDelete();
            $table->foreignId('ujian_id')->nullable()->constrained('ujians')->nullOnDelete(); // kosong = masih di bank soal
            $table->text('pertanyaan');
            $table->string('jenis'); // pilihan_ganda | isian | esai
            $table->json('pilihan')->nullable();
            $table->string('kunci')->nullable();
            $table->unsignedTinyInteger('bobot')->default(1);
            $table->string('kesulitan')->default('sedang'); // mudah | sedang | sulit
            $table->string('kompetensi_dasar')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('soal_ujians');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pelanggaran_ujians', function (Blueprint $table) {
            $table->id();
            $table->foreignId('percobaan_ujian_id')->constrained('percobaan_ujians')->cascadeOnDelete();
            $table->string('jenis'); // pindah_tab | keluar_fullscreen | salin_tempel
            $table->dateTime('dicatat_pada');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pelanggaran_ujians');
    }
};

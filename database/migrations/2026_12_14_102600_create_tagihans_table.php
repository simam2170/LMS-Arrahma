<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tagihans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained('siswas')->cascadeOnDelete();
            $table->string('judul');
            $table->string('jenis'); // spp | kegiatan | seragam | lainnya
            $table->unsignedInteger('nominal');
            $table->date('jatuh_tempo');
            $table->string('status')->default('belum'); // belum | menunggu | lunas
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tagihans');
    }
};

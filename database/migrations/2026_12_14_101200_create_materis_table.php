<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('materis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengampu_kelas_id')->constrained('pengampu_kelas')->cascadeOnDelete();
            $table->foreignId('tujuan_pembelajaran_id')->nullable()->constrained('tujuan_pembelajarans')->nullOnDelete();
            $table->string('judul');
            $table->string('bab');
            $table->string('jenis'); // pdf | video | slide | tautan
            $table->string('berkas')->nullable();
            $table->string('tautan')->nullable();
            $table->dateTime('rilis_pada')->nullable();
            $table->string('status')->default('draf'); // draf | terjadwal | terbit
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('materis');
    }
};

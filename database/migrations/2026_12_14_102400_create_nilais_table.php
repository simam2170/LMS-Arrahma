<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('nilais', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained('siswas')->cascadeOnDelete();
            $table->foreignId('pengampu_kelas_id')->constrained('pengampu_kelas')->cascadeOnDelete();
            $table->decimal('formatif', 5, 2)->nullable();
            $table->decimal('sumatif', 5, 2)->nullable();
            $table->decimal('tugas', 5, 2)->nullable();
            $table->decimal('kehadiran', 5, 2)->nullable();
            $table->decimal('nilai_akhir', 5, 2)->nullable();
            $table->unique(['siswa_id', 'pengampu_kelas_id']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nilais');
    }
};

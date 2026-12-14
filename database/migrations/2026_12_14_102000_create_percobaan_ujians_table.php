<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('percobaan_ujians', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ujian_id')->constrained('ujians')->cascadeOnDelete();
            $table->foreignId('siswa_id')->constrained('siswas')->cascadeOnDelete();
            $table->dateTime('mulai_pada');
            $table->dateTime('selesai_pada')->nullable();
            $table->decimal('nilai', 5, 2)->nullable();
            $table->string('status')->default('berlangsung'); // berlangsung | selesai
            $table->unique(['ujian_id', 'siswa_id']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('percobaan_ujians');
    }
};

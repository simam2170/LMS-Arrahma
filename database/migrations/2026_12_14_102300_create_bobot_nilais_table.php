<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bobot_nilais', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengampu_kelas_id')->unique()->constrained('pengampu_kelas')->cascadeOnDelete();
            $table->unsignedTinyInteger('formatif')->default(20);
            $table->unsignedTinyInteger('sumatif')->default(40);
            $table->unsignedTinyInteger('tugas')->default(25);
            $table->unsignedTinyInteger('kehadiran')->default(15);
            $table->unsignedTinyInteger('kktp')->default(75);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bobot_nilais');
    }
};

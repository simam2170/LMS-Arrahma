<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('gurus', function (Blueprint $table) {
            $table->string('nip')->nullable()->change();
            $table->string('jenis_kelamin', 1)->nullable()->after('nama');
            $table->string('no_hp')->nullable()->after('telepon');
            $table->text('alamat')->nullable()->after('no_hp');
        });

        Schema::table('siswas', function (Blueprint $table) {
            $table->string('nisn')->nullable()->change();
            $table->string('nis')->nullable()->unique()->after('kelas_id');
            $table->string('tempat_lahir')->nullable()->after('jenis_kelamin');
            $table->date('tanggal_lahir')->nullable()->after('tempat_lahir');
            $table->string('no_hp')->nullable()->after('tanggal_lahir');
            $table->text('alamat')->nullable()->after('no_hp');
        });

        Schema::table('kelas', function (Blueprint $table) {
            $table->string('tahun_ajaran', 9)->nullable()->change();
            $table->foreignId('tahun_ajaran_id')->nullable()->after('tahun_ajaran')->constrained('tahun_ajarans')->nullOnDelete();
            $table->foreignId('wali_kelas_id')->nullable()->after('wali_guru_id')->constrained('users')->nullOnDelete();
        });

        Schema::table('mata_pelajarans', function (Blueprint $table) {
            $table->string('kelompok', 20)->default('Wajib')->after('nama');
            $table->string('fase', 2)->nullable()->after('kelompok');
        });

        Schema::table('pengumumans', function (Blueprint $table) {
            $table->string('kategori', 30)->default('Umum')->after('judul');
            $table->string('status', 20)->default('Terbit')->after('isi');
            $table->dateTime('tanggal_terbit')->nullable()->after('status');
        });

        Schema::table('ujians', function (Blueprint $table) {
            $table->boolean('kunci_otomatis')->default(false)->after('blokir_salin');
        });
    }

    public function down(): void
    {
        Schema::table('ujians', function (Blueprint $table) {
            $table->dropColumn('kunci_otomatis');
        });

        Schema::table('pengumumans', function (Blueprint $table) {
            $table->dropColumn(['kategori', 'status', 'tanggal_terbit']);
        });

        Schema::table('mata_pelajarans', function (Blueprint $table) {
            $table->dropColumn(['kelompok', 'fase']);
        });

        Schema::table('kelas', function (Blueprint $table) {
            $table->dropConstrainedForeignId('tahun_ajaran_id');
            $table->dropConstrainedForeignId('wali_kelas_id');
        });

        Schema::table('siswas', function (Blueprint $table) {
            $table->dropUnique(['nis']);
            $table->dropColumn(['nis', 'tempat_lahir', 'tanggal_lahir', 'no_hp', 'alamat']);
        });

        Schema::table('gurus', function (Blueprint $table) {
            $table->dropColumn(['jenis_kelamin', 'no_hp', 'alamat']);
        });
    }
};

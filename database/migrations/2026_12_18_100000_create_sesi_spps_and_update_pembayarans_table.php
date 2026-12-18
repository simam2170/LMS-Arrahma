<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sesi_spps', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->unsignedTinyInteger('bulan'); // 1..12
            $table->unsignedSmallInteger('tahun');
            $table->foreignId('tahun_ajaran_id')->nullable()->constrained('tahun_ajarans')->nullOnDelete();
            $table->foreignId('kelas_id')->nullable()->constrained('kelas')->nullOnDelete(); // null = semua rombel
            $table->unsignedInteger('nominal');
            $table->date('jatuh_tempo');
            $table->string('status', 20)->default('aktif'); // aktif | tutup
            $table->text('keterangan')->nullable();
            $table->foreignId('dibuat_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::table('tagihans', function (Blueprint $table) {
            $table->foreignId('sesi_spp_id')->nullable()->after('siswa_id')->constrained('sesi_spps')->cascadeOnDelete();
            $table->string('status', 30)->default('belum_dibayar')->change();
            $table->text('catatan_admin')->nullable()->after('status');
            $table->unique(['sesi_spp_id', 'siswa_id']);
        });

        // Migrasi status lama agar konsisten memakai 3 status wajib
        DB::table('tagihans')->where('status', 'belum')->update(['status' => 'belum_dibayar']);
        DB::table('tagihans')->where('status', 'menunggu')->update(['status' => 'menunggu_verifikasi']);

        Schema::table('pembayarans', function (Blueprint $table) {
            $table->string('order_id')->nullable()->unique()->after('tagihan_id');
            $table->string('bank', 30)->nullable()->after('metode'); // bca | bni | bri | mandiri | permata
            $table->string('va_number', 64)->nullable()->after('bank');
            $table->string('biller_code', 32)->nullable()->after('va_number');
            $table->string('payment_type', 40)->nullable()->after('biller_code');
            $table->string('transaction_id', 100)->nullable()->after('payment_type');
            $table->string('transaction_status', 40)->nullable()->after('transaction_id');
            $table->json('midtrans_payload')->nullable()->after('transaction_status');
            $table->dateTime('kadaluarsa_pada')->nullable()->after('dibayar_pada');
            $table->text('catatan_admin')->nullable()->after('diverifikasi_oleh');
        });
    }

    public function down(): void
    {
        Schema::table('pembayarans', function (Blueprint $table) {
            $table->dropUnique(['order_id']);
            $table->dropColumn([
                'order_id', 'bank', 'va_number', 'biller_code', 'payment_type',
                'transaction_id', 'transaction_status', 'midtrans_payload',
                'kadaluarsa_pada', 'catatan_admin',
            ]);
        });

        DB::table('tagihans')->where('status', 'belum_dibayar')->update(['status' => 'belum']);
        DB::table('tagihans')->where('status', 'menunggu_verifikasi')->update(['status' => 'menunggu']);

        Schema::table('tagihans', function (Blueprint $table) {
            $table->dropUnique(['sesi_spp_id', 'siswa_id']);
            $table->dropConstrainedForeignId('sesi_spp_id');
            $table->dropColumn('catatan_admin');
        });

        Schema::dropIfExists('sesi_spps');
    }
};

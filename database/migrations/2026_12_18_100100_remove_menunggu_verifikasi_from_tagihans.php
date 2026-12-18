<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('tagihans')
            ->where('status', 'menunggu_verifikasi')
            ->update(['status' => 'belum_dibayar']);
    }

    public function down(): void
    {
        // Tidak perlu mengembalikan status menunggu_verifikasi
    }
};

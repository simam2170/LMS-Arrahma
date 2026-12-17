<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ujian extends Model
{
    protected $table = 'ujians';

    protected $fillable = ['pengampu_kelas_id', 'nama', 'jenis', 'mulai_pada', 'selesai_pada', 'durasi_menit', 'acak_soal', 'acak_jawaban', 'wajib_fullscreen', 'deteksi_pindah_tab', 'blokir_salin', 'kunci_otomatis', 'status'];

    protected $casts = ['mulai_pada' => 'datetime', 'selesai_pada' => 'datetime', 'acak_soal' => 'boolean', 'acak_jawaban' => 'boolean', 'wajib_fullscreen' => 'boolean', 'deteksi_pindah_tab' => 'boolean', 'blokir_salin' => 'boolean', 'kunci_otomatis' => 'boolean'];

    public function pengampuKelas()
    {
        return $this->belongsTo(PengampuKelas::class, 'pengampu_kelas_id');
    }

    public function soalUjians()
    {
        return $this->hasMany(SoalUjian::class, 'ujian_id');
    }

    public function percobaanUjians()
    {
        return $this->hasMany(PercobaanUjian::class, 'ujian_id');
    }
}

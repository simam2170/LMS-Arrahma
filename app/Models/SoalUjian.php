<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SoalUjian extends Model
{
    protected $table = 'soal_ujians';

    protected $fillable = ['mata_pelajaran_id', 'ujian_id', 'pertanyaan', 'jenis', 'pilihan', 'kunci', 'bobot', 'kesulitan', 'kompetensi_dasar'];

    protected $casts = ['pilihan' => 'array'];

    public function mataPelajaran()
    {
        return $this->belongsTo(MataPelajaran::class, 'mata_pelajaran_id');
    }

    public function ujian()
    {
        return $this->belongsTo(Ujian::class, 'ujian_id');
    }

    public function jawabanUjians()
    {
        return $this->hasMany(JawabanUjian::class, 'soal_ujian_id');
    }
}

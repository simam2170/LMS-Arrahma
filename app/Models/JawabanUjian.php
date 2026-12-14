<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JawabanUjian extends Model
{
    protected $table = 'jawaban_ujians';

    protected $fillable = ['percobaan_ujian_id', 'soal_ujian_id', 'jawaban', 'skor', 'ragu'];

    protected $casts = ['ragu' => 'boolean'];

    public function percobaanUjian()
    {
        return $this->belongsTo(PercobaanUjian::class, 'percobaan_ujian_id');
    }

    public function soalUjian()
    {
        return $this->belongsTo(SoalUjian::class, 'soal_ujian_id');
    }
}

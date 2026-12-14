<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PercobaanUjian extends Model
{
    protected $table = 'percobaan_ujians';

    protected $fillable = ['ujian_id', 'siswa_id', 'mulai_pada', 'selesai_pada', 'nilai', 'status'];

    protected $casts = ['mulai_pada' => 'datetime', 'selesai_pada' => 'datetime'];

    public function ujian()
    {
        return $this->belongsTo(Ujian::class, 'ujian_id');
    }

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }

    public function jawabanUjians()
    {
        return $this->hasMany(JawabanUjian::class, 'percobaan_ujian_id');
    }

    public function pelanggaranUjians()
    {
        return $this->hasMany(PelanggaranUjian::class, 'percobaan_ujian_id');
    }
}

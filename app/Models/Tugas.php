<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tugas extends Model
{
    protected $table = 'tugas';

    protected $fillable = ['pengampu_kelas_id', 'judul', 'deskripsi', 'jenis', 'tenggat'];

    protected $casts = ['tenggat' => 'datetime'];

    public function pengampuKelas()
    {
        return $this->belongsTo(PengampuKelas::class, 'pengampu_kelas_id');
    }

    public function rubrikTugas()
    {
        return $this->hasMany(RubrikTugas::class, 'tugas_id');
    }

    public function pengumpulanTugas()
    {
        return $this->hasMany(PengumpulanTugas::class, 'tugas_id');
    }
}

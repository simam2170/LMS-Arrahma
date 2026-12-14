<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    protected $table = 'kelas';

    protected $fillable = ['nama', 'tingkat', 'jurusan', 'tahun_ajaran', 'wali_guru_id'];

    public function waliGuru()
    {
        return $this->belongsTo(Guru::class, 'wali_guru_id');
    }

    public function siswas()
    {
        return $this->hasMany(Siswa::class, 'kelas_id');
    }

    public function pengampuKelas()
    {
        return $this->hasMany(PengampuKelas::class, 'kelas_id');
    }

    public function pengumumans()
    {
        return $this->hasMany(Pengumuman::class, 'kelas_id');
    }

    public function sesiPresensis()
    {
        return $this->hasMany(SesiPresensi::class, 'kelas_id');
    }
}

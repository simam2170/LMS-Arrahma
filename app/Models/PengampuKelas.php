<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PengampuKelas extends Model
{
    protected $table = 'pengampu_kelas';

    protected $fillable = ['guru_id', 'mata_pelajaran_id', 'kelas_id'];

    public function guru()
    {
        return $this->belongsTo(Guru::class, 'guru_id');
    }

    public function mataPelajaran()
    {
        return $this->belongsTo(MataPelajaran::class, 'mata_pelajaran_id');
    }

    public function mapel()
    {
        return $this->belongsTo(MataPelajaran::class, 'mata_pelajaran_id');
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    public function rombel()
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    public function getRombelIdAttribute()
    {
        return $this->kelas_id;
    }

    public function getMapelIdAttribute()
    {
        return $this->mata_pelajaran_id;
    }

    public function jadwalPelajarans()
    {
        return $this->hasMany(JadwalPelajaran::class, 'pengampu_kelas_id');
    }

    public function jadwal()
    {
        return $this->hasMany(JadwalPelajaran::class, 'pengampu_kelas_id');
    }

    public function materis()
    {
        return $this->hasMany(Materi::class, 'pengampu_kelas_id');
    }

    public function tugas()
    {
        return $this->hasMany(Tugas::class, 'pengampu_kelas_id');
    }

    public function ujians()
    {
        return $this->hasMany(Ujian::class, 'pengampu_kelas_id');
    }

    public function bobotNilais()
    {
        return $this->hasMany(BobotNilai::class, 'pengampu_kelas_id');
    }

    public function nilais()
    {
        return $this->hasMany(Nilai::class, 'pengampu_kelas_id');
    }
}

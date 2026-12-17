<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    protected $table = 'siswas';

    protected $fillable = [
        'user_id', 'kelas_id', 'nis', 'nisn', 'nama', 'jenis_kelamin',
        'tempat_lahir', 'tanggal_lahir', 'no_hp', 'alamat', 'nama_wali', 'telepon_wali',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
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

    public function presensis()
    {
        return $this->hasMany(Presensi::class, 'siswa_id');
    }

    public function pengajuanIzins()
    {
        return $this->hasMany(PengajuanIzin::class, 'siswa_id');
    }

    public function materiSelesais()
    {
        return $this->hasMany(MateriSelesai::class, 'siswa_id');
    }

    public function pengumpulanTugas()
    {
        return $this->hasMany(PengumpulanTugas::class, 'siswa_id');
    }

    public function percobaanUjians()
    {
        return $this->hasMany(PercobaanUjian::class, 'siswa_id');
    }

    public function nilais()
    {
        return $this->hasMany(Nilai::class, 'siswa_id');
    }

    public function tagihans()
    {
        return $this->hasMany(Tagihan::class, 'siswa_id');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Guru extends Model
{
    protected $table = 'gurus';

    protected $fillable = ['user_id', 'nip', 'nama', 'jenis_kelamin', 'telepon', 'no_hp', 'alamat'];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function kelas()
    {
        return $this->hasMany(Kelas::class, 'wali_guru_id');
    }

    public function pengampuKelas()
    {
        return $this->hasMany(PengampuKelas::class, 'guru_id');
    }

    public function sesiPresensis()
    {
        return $this->hasMany(SesiPresensi::class, 'guru_id');
    }

    public function pengajuanIzins()
    {
        return $this->hasMany(PengajuanIzin::class, 'diputuskan_oleh');
    }
}

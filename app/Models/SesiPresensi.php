<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SesiPresensi extends Model
{
    protected $table = 'sesi_presensis';

    protected $fillable = ['kelas_id', 'guru_id', 'pertemuan', 'kode', 'mulai_pada', 'berakhir_pada', 'status'];

    protected $casts = ['mulai_pada' => 'datetime', 'berakhir_pada' => 'datetime'];

    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    public function guru()
    {
        return $this->belongsTo(Guru::class, 'user_id');
    }

    public function presensis()
    {
        return $this->hasMany(Presensi::class, 'sesi_presensi_id');
    }

    public function aktif(): bool
    {
        return $this->status === 'buka' && $this->berakhir_pada->isFuture();
    }

    public function durasiMenit(): int
    {
        return (int) round($this->mulai_pada->diffInMinutes($this->berakhir_pada));
    }
}
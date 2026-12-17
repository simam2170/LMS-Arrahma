<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JadwalPelajaran extends Model
{
    public const HARI = [
        1 => 'Senin',
        2 => 'Selasa',
        3 => 'Rabu',
        4 => 'Kamis',
        5 => 'Jumat',
        6 => 'Sabtu',
    ];

    protected $table = 'jadwal_pelajarans';

    protected $fillable = ['pengampu_kelas_id', 'hari', 'jam_mulai', 'jam_selesai', 'ruangan'];

    public function pengampuKelas()
    {
        return $this->belongsTo(PengampuKelas::class, 'pengampu_kelas_id');
    }

    public function plotting()
    {
        return $this->belongsTo(PengampuKelas::class, 'pengampu_kelas_id');
    }

    public function getPlottingIdAttribute()
    {
        return $this->pengampu_kelas_id;
    }

    public function getNamaHariAttribute(): string
    {
        return self::HARI[(int) $this->hari] ?? (string) $this->hari;
    }

    public function getRuangAttribute(): ?string
    {
        return $this->ruangan;
    }
}

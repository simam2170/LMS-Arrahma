<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class JadwalUjian extends Model
{
    protected $table = 'jadwal_ujians';

    protected $fillable = ['paket_ujian_id', 'rombel_id', 'mapel_id', 'tanggal', 'jam_mulai', 'jam_selesai', 'ruang', 'token'];

    public function paketUjian()
    {
        return $this->belongsTo(PaketUjian::class, 'paket_ujian_id');
    }

    public function rombel()
    {
        return $this->belongsTo(Kelas::class, 'rombel_id');
    }

    public function mapel()
    {
        return $this->belongsTo(MataPelajaran::class, 'mapel_id');
    }

    public function getTanggalLabelAttribute(): string
    {
        return $this->tanggal ? Carbon::parse($this->tanggal)->format('d M Y') : '-';
    }
}

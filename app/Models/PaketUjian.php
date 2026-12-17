<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaketUjian extends Model
{
    protected $table = 'paket_ujians';

    protected $fillable = ['nama', 'jenis', 'tahun_ajaran_id', 'tanggal_mulai', 'tanggal_selesai'];

    protected $casts = [
        'tanggal_mulai'   => 'date',
        'tanggal_selesai' => 'date',
    ];

    public function tahunAjaran()
    {
        return $this->belongsTo(TahunAjaran::class, 'tahun_ajaran_id');
    }

    public function jadwal()
    {
        return $this->hasMany(JadwalUjian::class, 'paket_ujian_id');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PengajuanIzin extends Model
{
    protected $table = 'pengajuan_izins';

    protected $fillable = ['siswa_id', 'jenis', 'tanggal', 'keterangan', 'foto_surat', 'status', 'diputuskan_oleh'];

    protected $casts = ['tanggal' => 'date'];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }

    public function diputuskanOleh()
    {
        return $this->belongsTo(Guru::class, 'diputuskan_oleh');
    }
}

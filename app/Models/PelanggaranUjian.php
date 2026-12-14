<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PelanggaranUjian extends Model
{
    protected $table = 'pelanggaran_ujians';

    protected $fillable = ['percobaan_ujian_id', 'jenis', 'dicatat_pada'];

    protected $casts = ['dicatat_pada' => 'datetime'];

    public function percobaanUjian()
    {
        return $this->belongsTo(PercobaanUjian::class, 'percobaan_ujian_id');
    }
}

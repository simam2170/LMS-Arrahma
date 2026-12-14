<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TujuanPembelajaran extends Model
{
    protected $table = 'tujuan_pembelajarans';

    protected $fillable = ['mata_pelajaran_id', 'tingkat', 'kode', 'deskripsi', 'urutan_atp'];

    public function mataPelajaran()
    {
        return $this->belongsTo(MataPelajaran::class, 'mata_pelajaran_id');
    }

    public function materis()
    {
        return $this->hasMany(Materi::class, 'tujuan_pembelajaran_id');
    }
}

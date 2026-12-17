<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MataPelajaran extends Model
{
    protected $table = 'mata_pelajarans';

    protected $fillable = ['kode', 'nama', 'kelompok', 'fase', 'kktp'];

    public function pengampuKelas()
    {
        return $this->hasMany(PengampuKelas::class, 'mata_pelajaran_id');
    }

    public function tujuanPembelajarans()
    {
        return $this->hasMany(TujuanPembelajaran::class, 'mata_pelajaran_id');
    }

    public function soalUjians()
    {
        return $this->hasMany(SoalUjian::class, 'mata_pelajaran_id');
    }
}

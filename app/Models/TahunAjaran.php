<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TahunAjaran extends Model
{
    protected $table = 'tahun_ajarans';

    protected $fillable = ['nama', 'semester', 'tanggal_mulai', 'tanggal_selesai', 'aktif'];

    protected $casts = [
        'tanggal_mulai'   => 'date',
        'tanggal_selesai' => 'date',
        'aktif'           => 'boolean',
    ];

    public function kelas()
    {
        return $this->hasMany(Kelas::class, 'tahun_ajaran_id');
    }

    public function paketUjians()
    {
        return $this->hasMany(PaketUjian::class, 'tahun_ajaran_id');
    }

    public function nilaiSemesters()
    {
        return $this->hasMany(NilaiSemester::class, 'tahun_ajaran_id');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NilaiSemester extends Model
{
    protected $table = 'nilai_semesters';

    protected $fillable = ['siswa_id', 'mapel_id', 'tahun_ajaran_id', 'tugas', 'uts', 'uas', 'akhir'];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }

    public function mapel()
    {
        return $this->belongsTo(MataPelajaran::class, 'mapel_id');
    }

    public function tahunAjaran()
    {
        return $this->belongsTo(TahunAjaran::class, 'tahun_ajaran_id');
    }

    public static function hitungAkhir(float $tugas, float $uts, float $uas): float
    {
        return round(($tugas * 0.30) + ($uts * 0.30) + ($uas * 0.40), 2);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BobotNilai extends Model
{
    protected $table = 'bobot_nilais';

    protected $fillable = ['pengampu_kelas_id', 'formatif', 'sumatif', 'tugas', 'kehadiran', 'kktp'];

    public function pengampuKelas()
    {
        return $this->belongsTo(PengampuKelas::class, 'pengampu_kelas_id');
    }
}

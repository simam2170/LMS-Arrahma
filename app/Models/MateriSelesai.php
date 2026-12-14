<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MateriSelesai extends Model
{
    protected $table = 'materi_selesais';

    protected $fillable = ['materi_id', 'siswa_id', 'selesai_pada'];

    protected $casts = ['selesai_pada' => 'datetime'];

    public function materi()
    {
        return $this->belongsTo(Materi::class, 'materi_id');
    }

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }
}

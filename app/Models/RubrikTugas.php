<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RubrikTugas extends Model
{
    protected $table = 'rubrik_tugas';

    protected $fillable = ['tugas_id', 'kriteria', 'bobot'];

    public function tugas()
    {
        return $this->belongsTo(Tugas::class, 'tugas_id');
    }

    public function penilaianRubriks()
    {
        return $this->hasMany(PenilaianRubrik::class, 'rubrik_tugas_id');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PenilaianRubrik extends Model
{
    protected $table = 'penilaian_rubriks';

    protected $fillable = ['pengumpulan_tugas_id', 'rubrik_tugas_id', 'skor'];
}
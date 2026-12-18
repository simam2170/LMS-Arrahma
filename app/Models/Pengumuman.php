<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengumuman extends Model
{
    protected $table = 'pengumumans';

    protected $fillable = ['judul', 'kategori', 'isi', 'gambar', 'status', 'tanggal_terbit', 'dibuat_oleh', 'kelas_id'];

    protected $casts = [
        'tanggal_terbit' => 'datetime',
    ];

    public function dibuatOleh()
    {
        return $this->belongsTo(User::class, 'dibuat_oleh');
    }

    public function penulis()
    {
        return $this->belongsTo(User::class, 'dibuat_oleh');
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }
}

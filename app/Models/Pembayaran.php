<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    protected $table = 'pembayarans';

    protected $fillable = ['tagihan_id', 'metode', 'nominal', 'bukti', 'status', 'dibayar_pada', 'diverifikasi_oleh'];

    protected $casts = ['dibayar_pada' => 'datetime'];

    public function diverifikasiOleh()
    {
        return $this->belongsTo(User::class, 'diverifikasi_oleh');
    }

    public function tagihan()
    {
        return $this->belongsTo(Tagihan::class, 'tagihan_id');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tagihan extends Model
{
    public const STATUS_BELUM_DIBAYAR = 'belum_dibayar';
    public const STATUS_LUNAS = 'lunas';

    public const STATUS_LABELS = [
        self::STATUS_BELUM_DIBAYAR => 'Belum Dibayar',
        self::STATUS_LUNAS         => 'Lunas',
    ];

    protected $table = 'tagihans';

    protected $fillable = [
        'siswa_id', 'sesi_spp_id', 'judul', 'jenis',
        'nominal', 'jatuh_tempo', 'status', 'catatan_admin',
    ];

    protected $casts = ['jatuh_tempo' => 'date'];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }

    public function sesiSpp()
    {
        return $this->belongsTo(SesiSpp::class, 'sesi_spp_id');
    }

    public function pembayarans()
    {
        return $this->hasMany(Pembayaran::class, 'tagihan_id');
    }

    public function pembayaranTerbaru()
    {
        return $this->hasOne(Pembayaran::class, 'tagihan_id')->latestOfMany();
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS_LABELS[$this->status] ?? ucfirst(str_replace('_', ' ', (string) $this->status));
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SesiSpp extends Model
{
    public const BULAN = [
        1  => 'Januari',
        2  => 'Februari',
        3  => 'Maret',
        4  => 'April',
        5  => 'Mei',
        6  => 'Juni',
        7  => 'Juli',
        8  => 'Agustus',
        9  => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember',
    ];

    protected $table = 'sesi_spps';

    protected $fillable = [
        'judul', 'bulan', 'tahun', 'tahun_ajaran_id', 'kelas_id',
        'nominal', 'jatuh_tempo', 'status', 'keterangan', 'dibuat_oleh',
    ];

    protected $casts = [
        'jatuh_tempo' => 'date',
    ];

    public function tahunAjaran()
    {
        return $this->belongsTo(TahunAjaran::class, 'tahun_ajaran_id');
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    public function pembuat()
    {
        return $this->belongsTo(User::class, 'dibuat_oleh');
    }

    public function tagihans()
    {
        return $this->hasMany(Tagihan::class, 'sesi_spp_id');
    }

    public function getPeriodeLabelAttribute(): string
    {
        return (self::BULAN[(int) $this->bulan] ?? $this->bulan) . ' ' . $this->tahun;
    }
}

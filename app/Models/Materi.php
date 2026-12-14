<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Materi extends Model
{
    protected $table = 'materis';

    protected $fillable = ['pengampu_kelas_id', 'tujuan_pembelajaran_id', 'judul', 'bab', 'jenis', 'berkas', 'tautan', 'rilis_pada', 'status'];

    protected $casts = ['rilis_pada' => 'datetime'];

    public function pengampuKelas()
    {
        return $this->belongsTo(PengampuKelas::class, 'pengampu_kelas_id');
    }

    public function tujuanPembelajaran()
    {
        return $this->belongsTo(TujuanPembelajaran::class, 'tujuan_pembelajaran_id');
    }

    public function materiSelesais()
    {
        return $this->hasMany(MateriSelesai::class, 'materi_id');
    }

    /** Materi yang sudah boleh dilihat siswa: terbit, atau terjadwal yang waktunya sudah lewat. */
    public function scopeTampil(Builder $q): Builder
    {
        return $q->where(function ($w) {
            $w->where('status', 'terbit')
              ->orWhere(fn ($x) => $x->where('status', 'terjadwal')->where('rilis_pada', '<=', now()));
        });
    }

    public function tampil(): bool
    {
        return $this->status === 'terbit'
            || ($this->status === 'terjadwal' && $this->rilis_pada && $this->rilis_pada->lte(now()));
    }

    /** [label, kelas pill] untuk ditampilkan di tabel guru. */
    public function statusInfo(): array
    {
        if ($this->status === 'draf') {
            return ['Draf', 'bad'];
        }
        if ($this->status === 'terjadwal' && $this->rilis_pada && $this->rilis_pada->isFuture()) {
            return ['Terjadwal ' . $this->rilis_pada->format('d/m H:i'), 'warn'];
        }
        return ['Terbit', 'ok'];
    }

    /** Kirim berkas dari disk privat (storage/app/private). Video & PDF dibuka di browser, slide diunduh. */
    public function responBerkas()
    {
        abort_unless($this->berkas && Storage::disk('local')->exists($this->berkas), 404, 'Berkas tidak ditemukan.');

        $path = Storage::disk('local')->path($this->berkas);
        $nama = Str::slug($this->judul) . '.' . pathinfo($this->berkas, PATHINFO_EXTENSION);

        return $this->jenis === 'slide'
            ? response()->download($path, $nama)
            : response()->file($path, ['Content-Disposition' => 'inline; filename="' . $nama . '"']);
    }
}
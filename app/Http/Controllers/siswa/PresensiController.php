<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Presensi;
use App\Models\SesiPresensi;
use Illuminate\Http\Request;

class PresensiController extends Controller
{
    public function absen(Request $request)
    {
        $request->validate(['kode' => 'required|string|size:6']);
        $siswa = auth()->user()->siswa; // sesuaikan

        $sesi = SesiPresensi::where('kode', strtoupper($request->kode))
            ->where('kelas_id', $siswa->kelas_id)
            ->where('status', 'buka')
            ->where('ditutup_pada', '>', now())
            ->first();

        if (! $sesi) {
            return back()->withErrors(['kode' => 'Kode salah atau sesi sudah ditutup.']);
        }

        // hanya ubah yang masih "belum", supaya izin/sakit tidak tertimpa
        Presensi::where('sesi_presensi_id', $sesi->id)
            ->where('siswa_id', $siswa->id)
            ->where('status', 'alpa')
            ->update(['status' => 'hadir', 'waktu_absen' => now()]);

        return back()->with('success', 'Presensi berhasil dicatat.');
    }
}
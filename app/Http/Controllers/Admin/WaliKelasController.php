<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\TahunAjaran;
use App\Models\User;
use Illuminate\Http\Request;

class WaliKelasController extends Controller
{
    public function index(Request $request)
    {
        $daftarTahun = TahunAjaran::orderByDesc('aktif')->orderByDesc('tanggal_mulai')->get();
        $tahunId = $request->has('tahun_ajaran_id')
            ? $request->query('tahun_ajaran_id')
            : ($daftarTahun->firstWhere('aktif', true)?->id ?? '');

        $daftar = Kelas::with(['tahunAjaran', 'waliKelas'])
            ->withCount('siswa')
            ->when($tahunId, fn ($q) => $q->where('tahun_ajaran_id', $tahunId))
            ->orderBy('tingkat')
            ->orderBy('nama')
            ->get();

        $daftarGuru = User::where('role', 'guru')->orderBy('name')->get();

        return view('admin.wali-kelas.index', compact('daftar', 'daftarTahun', 'daftarGuru', 'tahunId'));
    }

    public function update(Request $request, Kelas $rombel)
    {
        $data = $request->validate([
            'wali_kelas_id' => ['nullable', 'exists:users,id'],
        ]);

        $waliUserId = $data['wali_kelas_id'] ?: null;

        if ($waliUserId && $rombel->tahun_ajaran_id) {
            $bentrok = Kelas::where('tahun_ajaran_id', $rombel->tahun_ajaran_id)
                ->where('wali_kelas_id', $waliUserId)
                ->where('id', '!=', $rombel->id)
                ->first();

            if ($bentrok) {
                return back()->withErrors([
                    'wali_kelas_id' => "Guru tersebut sudah menjadi wali kelas {$bentrok->nama} pada semester yang sama.",
                ]);
            }
        }

        $rombel->update([
            'wali_kelas_id' => $waliUserId,
            'wali_guru_id'  => $waliUserId ? Guru::where('user_id', $waliUserId)->value('id') : null,
        ]);

        return back()->with('success', "Wali kelas {$rombel->nama} berhasil diperbarui.");
    }
}

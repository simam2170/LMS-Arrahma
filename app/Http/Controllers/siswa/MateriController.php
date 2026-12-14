<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Materi;
use App\Models\MateriSelesai;
use App\Models\Siswa;
use Illuminate\Http\Request;

class MateriController extends Controller
{
    private function siswa(): Siswa
    {
        $siswa = auth()->user()->siswa;
        abort_if(! $siswa, 403, 'Akun ini belum terhubung ke data siswa.');
        return $siswa;
    }

    /** Materi harus sudah tampil dan milik kelas siswa. */
    private function boleh(Materi $materi, Siswa $siswa): void
    {
        abort_unless($materi->tampil() && $materi->pengampuKelas->kelas_id === $siswa->kelas_id, 404);
    }

    public function index()
    {
        $siswa = $this->siswa();

        $materis = Materi::query()->tampil()
            ->whereHas('pengampuKelas', fn ($q) => $q->where('kelas_id', $siswa->kelas_id))
            ->with('pengampuKelas.mataPelajaran')
            ->orderBy('id')->get();

        // mata pelajaran => bab => daftar materi
        $grup = $materis
            ->groupBy(fn ($m) => $m->pengampuKelas->mataPelajaran->nama)
            ->sortKeys()
            ->map(fn ($per) => $per->groupBy('bab')->sortKeys(SORT_NATURAL | SORT_FLAG_CASE));

        $selesai = MateriSelesai::where('siswa_id', $siswa->id)->pluck('materi_id')->all();

        return view('siswa.materi', compact('grup', 'selesai'));
    }

    public function selesai(Request $request, Materi $materi)
    {
        $siswa = $this->siswa();
        $this->boleh($materi, $siswa);

        $selesai = $request->validate(['selesai' => 'required|boolean'])['selesai'];

        if ($selesai) {
            MateriSelesai::updateOrCreate(
                ['materi_id' => $materi->id, 'siswa_id' => $siswa->id],
                ['selesai_pada' => now()]
            );
        } else {
            MateriSelesai::where('materi_id', $materi->id)->where('siswa_id', $siswa->id)->delete();
        }

        return response()->json(['ok' => true, 'selesai' => (bool) $selesai]);
    }

    public function berkas(Materi $materi)
    {
        $this->boleh($materi, $this->siswa());
        return $materi->responBerkas();
    }
}
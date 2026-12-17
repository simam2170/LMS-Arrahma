<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Nilai;
use App\Models\NilaiSemester;
use App\Models\PengampuKelas;
use App\Models\PengumpulanTugas;
use App\Models\PercobaanUjian;
use App\Models\Siswa;
use App\Models\Tugas;
use App\Models\Ujian;

class NilaiController extends Controller
{
    public function index()
    {
        $siswa = auth()->user()->siswa;
        abort_if(! $siswa, 403, 'Akun ini belum terhubung ke data siswa.');

        $kktpDefault = 75;
        $pengampuList = $siswa->kelas_id
            ? PengampuKelas::with(['mataPelajaran', 'bobotNilais'])
                ->where('kelas_id', $siswa->kelas_id)
                ->get()
            : collect();

        $savedNilais = Nilai::where('siswa_id', $siswa->id)->get()->keyBy('pengampu_kelas_id');
        $semesterNilais = NilaiSemester::with('mapel')
            ->where('siswa_id', $siswa->id)
            ->latest()
            ->get()
            ->keyBy('mapel_id');

        $nilai = [];

        foreach ($pengampuList as $p) {
            $mapel = $p->mataPelajaran;
            $saved = $savedNilais->get($p->id);
            $sem   = $semesterNilais->get($mapel->id);
            $kktp  = $p->bobotNilais->first()?->kktp ?? $mapel->kktp ?? $kktpDefault;

            $tugasIds   = Tugas::where('pengampu_kelas_id', $p->id)->pluck('id');
            $kuisIds    = Ujian::where('pengampu_kelas_id', $p->id)->where('jenis', 'kuis')->pluck('id');
            $ptsIds     = Ujian::where('pengampu_kelas_id', $p->id)->where('jenis', 'pts')->pluck('id');
            $pasIds     = Ujian::where('pengampu_kelas_id', $p->id)->where('jenis', 'pas')->pluck('id');

            $tugasVal = $tugasIds->isNotEmpty()
                ? PengumpulanTugas::whereIn('tugas_id', $tugasIds)->where('siswa_id', $siswa->id)->where('status', 'dinilai')->avg('nilai')
                : null;
            $uhVal = $kuisIds->isNotEmpty()
                ? PercobaanUjian::whereIn('ujian_id', $kuisIds)->where('siswa_id', $siswa->id)->whereNotNull('nilai')->avg('nilai')
                : null;
            $ptsVal = $ptsIds->isNotEmpty()
                ? PercobaanUjian::whereIn('ujian_id', $ptsIds)->where('siswa_id', $siswa->id)->whereNotNull('nilai')->avg('nilai')
                : null;
            $pasVal = $pasIds->isNotEmpty()
                ? PercobaanUjian::whereIn('ujian_id', $pasIds)->where('siswa_id', $siswa->id)->whereNotNull('nilai')->avg('nilai')
                : null;

            $tugas = $tugasVal ?? $saved?->tugas ?? $sem?->tugas;
            $uh    = $uhVal ?? $saved?->formatif;
            $pts   = $ptsVal ?? $sem?->uts ?? $saved?->sumatif;
            $pas   = $pasVal ?? $sem?->uas;

            $komponen = collect([$tugas, $uh, $pts, $pas])->filter(fn ($v) => $v !== null);
            $akhir = $saved?->nilai_akhir ?? ($sem?->akhir ?? ($komponen->isNotEmpty() ? round($komponen->avg(), 1) : 0));

            $nilai[] = [
                'mapel' => $mapel->nama,
                'tugas' => $tugas !== null ? round((float) $tugas, 1) : null,
                'uh'    => $uh !== null ? round((float) $uh, 1) : null,
                'pts'   => $pts !== null ? round((float) $pts, 1) : null,
                'pas'   => $pas !== null ? round((float) $pas, 1) : null,
                'akhir' => round((float) $akhir, 1),
                'kktp'  => $kktp,
            ];
        }

        // Tambahkan nilai semester dari mapel di luar plotting jika ada
        foreach ($semesterNilais as $mapelId => $sem) {
            if (! $pengampuList->contains('mata_pelajaran_id', $mapelId)) {
                $nilai[] = [
                    'mapel' => $sem->mapel->nama ?? '-',
                    'tugas' => round((float) $sem->tugas, 1),
                    'uh'    => null,
                    'pts'   => round((float) $sem->uts, 1),
                    'pas'   => round((float) $sem->uas, 1),
                    'akhir' => round((float) $sem->akhir, 1),
                    'kktp'  => $sem->mapel->kktp ?? $kktpDefault,
                ];
            }
        }

        $koleksi = collect($nilai);
        $rataRata = $koleksi->isNotEmpty() ? round($koleksi->avg('akhir'), 1) : 0;
        $tuntas = $koleksi->filter(fn ($r) => $r['akhir'] >= $r['kktp'])->count();

        return view('siswa.nilai', compact('nilai', 'rataRata', 'tuntas', 'kktpDefault'));
    }
}

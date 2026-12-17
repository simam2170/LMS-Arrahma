<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use App\Models\PengampuKelas;
use App\Models\PercobaanUjian;
use App\Models\Ujian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KoreksiController extends Controller
{
    private function guru(): Guru
    {
        $guru = auth()->user()->guru;
        abort_if(! $guru, 403, 'Akun ini belum terhubung ke data guru.');
        return $guru;
    }

    public function index(Request $request)
    {
        $guru = $this->guru();
        $pengampuIds = PengampuKelas::where('guru_id', $guru->id)->pluck('id');

        $daftarUjian = Ujian::with(['pengampuKelas.kelas', 'pengampuKelas.mataPelajaran'])
            ->whereIn('pengampu_kelas_id', $pengampuIds)
            ->latest()
            ->get();

        $ujian = $daftarUjian->firstWhere('id', (int) $request->query('ujian_id'))
            ?? $daftarUjian->first();

        $soalEsai = collect();
        $percobaans = collect();
        $maksObjektif = 0;

        if ($ujian) {
            $ujian->load('soalUjians');
            $soalObjektif = $ujian->soalUjians->where('jenis', '!=', 'esai');
            $soalEsai = $ujian->soalUjians->where('jenis', 'esai')->values();
            $maksObjektif = (int) $soalObjektif->sum('bobot');

            $percobaans = PercobaanUjian::with(['siswa', 'jawabanUjians'])
                ->where('ujian_id', $ujian->id)
                ->get()
                ->sortBy(fn ($p) => $p->siswa->nama ?? '')
                ->values();
        }

        return view('guru.koreksi', compact('daftarUjian', 'ujian', 'soalEsai', 'percobaans', 'maksObjektif'));
    }

    public function simpan(Request $request, Ujian $ujian)
    {
        $guru = $this->guru();
        abort_unless($ujian->pengampuKelas && $ujian->pengampuKelas->guru_id === $guru->id, 403);

        $ujian->load('soalUjians');
        $soalEsai = $ujian->soalUjians->where('jenis', 'esai')->keyBy('id');
        $totalBobot = max(1, (int) $ujian->soalUjians->sum('bobot'));

        $skorInput = $request->input('skor', []);

        DB::transaction(function () use ($ujian, $soalEsai, $totalBobot, $skorInput) {
            $percobaans = PercobaanUjian::with('jawabanUjians')->where('ujian_id', $ujian->id)->get();

            foreach ($percobaans as $percobaan) {
                $inputSiswa = $skorInput[$percobaan->id] ?? [];

                foreach ($soalEsai as $soalId => $soal) {
                    if (array_key_exists($soalId, $inputSiswa)) {
                        $nilaiEsai = max(0, min((float) $soal->bobot, (float) $inputSiswa[$soalId]));
                        $percobaan->jawabanUjians()->updateOrCreate(
                            ['soal_ujian_id' => $soalId],
                            ['skor' => $nilaiEsai]
                        );
                    }
                }

                $percobaan->load('jawabanUjians');
                $totalSkor = (float) $percobaan->jawabanUjians->sum('skor');
                $nilaiAkhir = round(($totalSkor / $totalBobot) * 100, 2);

                $percobaan->update(['nilai' => $nilaiAkhir]);
            }
        });

        return back()->with('success', 'Hasil koreksi berhasil disimpan.');
    }
}

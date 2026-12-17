<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\PelanggaranUjian;
use App\Models\PengampuKelas;
use App\Models\PercobaanUjian;
use App\Models\Siswa;
use App\Models\Ujian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UjianController extends Controller
{
    private function siswa(): Siswa
    {
        $siswa = auth()->user()->siswa;
        abort_if(! $siswa, 403, 'Akun ini belum terhubung ke data siswa.');
        return $siswa;
    }

    public function index()
    {
        $siswa = $this->siswa();
        $pengampuIds = $siswa->kelas_id
            ? PengampuKelas::where('kelas_id', $siswa->kelas_id)->pluck('id')
            : collect();

        $ujians = $pengampuIds->isNotEmpty()
            ? Ujian::with(['pengampuKelas.mataPelajaran'])
                ->withCount('soalUjians')
                ->whereIn('pengampu_kelas_id', $pengampuIds)
                ->whereIn('status', ['terbit', 'selesai'])
                ->orderByDesc('mulai_pada')
                ->get()
            : collect();

        $percobaans = PercobaanUjian::where('siswa_id', $siswa->id)->get()->keyBy('ujian_id');

        return view('siswa.ujian', compact('ujians', 'percobaans'));
    }

    public function kerjakan(Ujian $ujian)
    {
        $siswa = $this->siswa();
        abort_unless($ujian->pengampuKelas && $ujian->pengampuKelas->kelas_id === $siswa->kelas_id, 403);
        abort_unless($ujian->status === 'terbit' && $ujian->mulai_pada->lte(now()) && $ujian->selesai_pada->gte(now()), 403, 'Ujian belum dibuka atau sudah ditutup.');

        $percobaan = PercobaanUjian::firstOrCreate(
            ['ujian_id' => $ujian->id, 'siswa_id' => $siswa->id],
            ['mulai_pada' => now(), 'status' => 'berlangsung']
        );

        if ($percobaan->status === 'selesai') {
            return redirect()->route('siswa.ujian')->with('info', 'Kamu sudah menyelesaikan ujian ini.');
        }

        $ujian->load(['pengampuKelas.mataPelajaran', 'soalUjians']);
        $soals = $ujian->soalUjians;
        if ($ujian->acak_soal) {
            $soals = $soals->shuffle()->values();
        }

        $js = $soals->map(function ($s) use ($ujian) {
            $opsi = [];
            if ($s->jenis === 'pilihan_ganda' && is_array($s->pilihan)) {
                foreach ($s->pilihan as $idx => $teks) {
                    $opsi[] = ['i' => $idx, 't' => $teks];
                }
                if ($ujian->acak_jawaban) {
                    shuffle($opsi);
                }
            }

            return [
                'id'   => $s->id,
                'type' => $s->jenis,
                'q'    => $s->pertanyaan,
                'o'    => $opsi,
            ];
        })->values();

        $batas = $percobaan->mulai_pada->copy()->addMinutes((int) $ujian->durasi_menit);
        if ($ujian->selesai_pada->lt($batas)) {
            $batas = $ujian->selesai_pada;
        }
        $sisaDetik = max(1, (int) now()->diffInSeconds($batas, false));

        return view('siswa.ujian-kerjakan', compact('ujian', 'percobaan', 'js', 'sisaDetik'));
    }

    public function selesai(Request $request, Ujian $ujian)
    {
        $siswa = $this->siswa();
        abort_unless($ujian->pengampuKelas && $ujian->pengampuKelas->kelas_id === $siswa->kelas_id, 403);

        $percobaan = PercobaanUjian::where('ujian_id', $ujian->id)
            ->where('siswa_id', $siswa->id)
            ->firstOrFail();

        if ($percobaan->status === 'selesai') {
            return response()->json(['message' => 'Ujian sudah dikumpulkan sebelumnya.'], 422);
        }

        $ujian->load('soalUjians');
        $jawabanInput = $request->input('jawaban', []);
        $raguInput    = $request->input('ragu', []);
        $pelanggaran  = $request->input('pelanggaran', []);

        $result = DB::transaction(function () use ($ujian, $percobaan, $jawabanInput, $raguInput, $pelanggaran) {
            $totalBobot = max(1, (int) $ujian->soalUjians->sum('bobot'));
            $totalSkor  = 0.0;
            $benar      = 0;
            $review     = [];

            foreach ($ujian->soalUjians as $soal) {
                $jwb = $jawabanInput[$soal->id] ?? null;
                $isRagu = ! empty($raguInput[$soal->id]);
                $skor = 0.0;

                if ($soal->jenis === 'pilihan_ganda') {
                    if ($jwb !== null && (string) $jwb === (string) $soal->kunci) {
                        $skor = (float) $soal->bobot;
                        $benar++;
                    }
                } elseif ($soal->jenis === 'isian') {
                    if ($jwb !== null && $soal->kunci !== null && strcasecmp(trim((string) $jwb), trim((string) $soal->kunci)) === 0) {
                        $skor = (float) $soal->bobot;
                        $benar++;
                    }
                } else {
                    // Esai menunggu koreksi guru
                    $skor = 0.0;
                }

                $totalSkor += $skor;

                $percobaan->jawabanUjians()->updateOrCreate(
                    ['soal_ujian_id' => $soal->id],
                    [
                        'jawaban' => $jwb !== null ? (string) $jwb : null,
                        'skor'    => $soal->jenis === 'esai' ? null : $skor,
                        'ragu'    => $isRagu,
                    ]
                );

                $review[] = [
                    'id'      => $soal->id,
                    'type'    => $soal->jenis,
                    'q'       => $soal->pertanyaan,
                    'o'       => $soal->pilihan ?? [],
                    'k'       => $soal->kunci,
                    'ans'     => $jwb,
                ];
            }

            foreach ((array) $pelanggaran as $p) {
                if (! empty($p['jenis'])) {
                    PelanggaranUjian::create([
                        'percobaan_ujian_id' => $percobaan->id,
                        'jenis'              => substr((string) $p['jenis'], 0, 50),
                        'dicatat_pada'       => now(),
                    ]);
                }
            }

            $nilai = round(($totalSkor / $totalBobot) * 100, 1);

            $percobaan->update([
                'selesai_pada' => now(),
                'nilai'        => $nilai,
                'status'       => 'selesai',
            ]);

            return [
                'nilai'  => $nilai,
                'benar'  => $benar,
                'total'  => $ujian->soalUjians->count(),
                'ada_esai' => $ujian->soalUjians->contains('jenis', 'esai'),
                'review' => $review,
            ];
        });

        return response()->json($result);
    }
}

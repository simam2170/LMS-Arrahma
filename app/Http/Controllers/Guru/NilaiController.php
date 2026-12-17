<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\BobotNilai;
use App\Models\Guru;
use App\Models\Nilai;
use App\Models\PengampuKelas;
use App\Models\PengumpulanTugas;
use App\Models\PercobaanUjian;
use App\Models\Presensi;
use App\Models\SesiPresensi;
use App\Models\Siswa;
use App\Models\Tugas;
use App\Models\Ujian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class NilaiController extends Controller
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

        $pengampuList = PengampuKelas::with(['kelas', 'mataPelajaran'])
            ->where('guru_id', $guru->id)
            ->get();

        $aktif = $pengampuList->firstWhere('id', (int) $request->query('pengampu_id'))
            ?? $pengampuList->first();

        $bobot = [
            'f'    => 20,
            's'    => 40,
            't'    => 25,
            'h'    => 15,
            'kktp' => 75,
        ];
        $rows = [];

        if ($aktif) {
            $bobotModel = BobotNilai::where('pengampu_kelas_id', $aktif->id)->first();
            $bobot = [
                'f'    => $bobotModel->formatif ?? 20,
                's'    => $bobotModel->sumatif ?? 40,
                't'    => $bobotModel->tugas ?? 25,
                'h'    => $bobotModel->kehadiran ?? 15,
                'kktp' => $bobotModel->kktp ?? ($aktif->mataPelajaran->kktp ?? 75),
            ];

            $rows = $this->buildRekap($aktif, $bobot);
        }

        return view('guru.nilai', compact('pengampuList', 'aktif', 'bobot', 'rows'));
    }

    public function simpan(Request $request, PengampuKelas $pengampu)
    {
        $guru = $this->guru();
        abort_unless($pengampu->guru_id === $guru->id, 403);

        $data = $request->validate([
            'formatif'  => ['required', 'integer', 'min:0', 'max:100'],
            'sumatif'   => ['required', 'integer', 'min:0', 'max:100'],
            'tugas'     => ['required', 'integer', 'min:0', 'max:100'],
            'kehadiran' => ['required', 'integer', 'min:0', 'max:100'],
            'kktp'      => ['required', 'integer', 'min:0', 'max:100'],
        ]);

        if (($data['formatif'] + $data['sumatif'] + $data['tugas'] + $data['kehadiran']) !== 100) {
            return back()->withErrors(['bobot' => 'Total bobot penilaian harus tepat 100%.']);
        }

        $bobot = [
            'f'    => $data['formatif'],
            's'    => $data['sumatif'],
            't'    => $data['tugas'],
            'h'    => $data['kehadiran'],
            'kktp' => $data['kktp'],
        ];

        $rows = $this->buildRekap($pengampu, $bobot);

        DB::transaction(function () use ($pengampu, $data, $rows) {
            BobotNilai::updateOrCreate(
                ['pengampu_kelas_id' => $pengampu->id],
                $data
            );

            foreach ($rows as $r) {
                Nilai::updateOrCreate(
                    ['siswa_id' => $r['siswa_id'], 'pengampu_kelas_id' => $pengampu->id],
                    [
                        'formatif'    => $r['formatif'],
                        'sumatif'     => $r['sumatif'],
                        'tugas'       => $r['tugas'],
                        'kehadiran'   => $r['kehadiran'],
                        'nilai_akhir' => $r['akhir'],
                    ]
                );
            }
        });

        return redirect()->route('guru.nilai', ['pengampu_id' => $pengampu->id])
            ->with('success', 'Bobot dan rekap nilai berhasil disimpan ke database.');
    }

    public function ekspor(PengampuKelas $pengampu)
    {
        $guru = $this->guru();
        abort_unless($pengampu->guru_id === $guru->id, 403);

        $bobotModel = BobotNilai::where('pengampu_kelas_id', $pengampu->id)->first();
        $bobot = [
            'f'    => $bobotModel->formatif ?? 20,
            's'    => $bobotModel->sumatif ?? 40,
            't'    => $bobotModel->tugas ?? 25,
            'h'    => $bobotModel->kehadiran ?? 15,
            'kktp' => $bobotModel->kktp ?? ($pengampu->mataPelajaran->kktp ?? 75),
        ];

        $rows = $this->buildRekap($pengampu, $bobot);
        $namaFile = 'erapor-' . \Illuminate\Support\Str::slug($pengampu->kelas->nama . '-' . $pengampu->mataPelajaran->nama) . '.csv';

        return response()->streamDownload(function () use ($rows, $bobot) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['NISN', 'Nama', 'Formatif', 'Sumatif', 'Tugas', 'Kehadiran', 'Nilai Akhir', 'Tindak Lanjut']);
            foreach ($rows as $r) {
                $tl = $r['akhir'] < $bobot['kktp'] ? 'Remedial' : ($r['akhir'] >= 90 ? 'Pengayaan' : 'Tuntas');
                fputcsv($out, [$r['nisn'], $r['nama'], $r['formatif'], $r['sumatif'], $r['tugas'], $r['kehadiran'], $r['akhir'], $tl]);
            }
            fclose($out);
        }, $namaFile, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function buildRekap(PengampuKelas $pengampu, array $bobot): array
    {
        $siswas = Siswa::where('kelas_id', $pengampu->kelas_id)->orderBy('nama')->get();
        $saved = Nilai::where('pengampu_kelas_id', $pengampu->id)->get()->keyBy('siswa_id');

        $tugasIds = Tugas::where('pengampu_kelas_id', $pengampu->id)->pluck('id');
        $kuisIds = Ujian::where('pengampu_kelas_id', $pengampu->id)->where('jenis', 'kuis')->pluck('id');
        $sumatifIds = Ujian::where('pengampu_kelas_id', $pengampu->id)->whereIn('jenis', ['pts', 'pas'])->pluck('id');
        $sesiIds = SesiPresensi::where('kelas_id', $pengampu->kelas_id)->pluck('id');

        return $siswas->map(function ($s) use ($saved, $tugasIds, $kuisIds, $sumatifIds, $sesiIds, $bobot) {
            $existing = $saved->get($s->id);

            $tugasAvg = $tugasIds->isNotEmpty()
                ? PengumpulanTugas::whereIn('tugas_id', $tugasIds)
                    ->where('siswa_id', $s->id)
                    ->where('status', 'dinilai')
                    ->avg('nilai')
                : null;

            $formatifAvg = $kuisIds->isNotEmpty()
                ? PercobaanUjian::whereIn('ujian_id', $kuisIds)
                    ->where('siswa_id', $s->id)
                    ->whereNotNull('nilai')
                    ->avg('nilai')
                : null;

            $sumatifAvg = $sumatifIds->isNotEmpty()
                ? PercobaanUjian::whereIn('ujian_id', $sumatifIds)
                    ->where('siswa_id', $s->id)
                    ->whereNotNull('nilai')
                    ->avg('nilai')
                : null;

            $kehadiranPct = null;
            if ($sesiIds->isNotEmpty()) {
                $totalSesi = Presensi::whereIn('sesi_presensi_id', $sesiIds)->where('siswa_id', $s->id)->count();
                if ($totalSesi > 0) {
                    $hadir = Presensi::whereIn('sesi_presensi_id', $sesiIds)->where('siswa_id', $s->id)->where('status', 'hadir')->count();
                    $kehadiranPct = round(($hadir / $totalSesi) * 100, 1);
                }
            }

            $f = round((float) ($formatifAvg ?? $existing?->formatif ?? 0), 1);
            $sm = round((float) ($sumatifAvg ?? $existing?->sumatif ?? 0), 1);
            $t = round((float) ($tugasAvg ?? $existing?->tugas ?? 0), 1);
            $h = round((float) ($kehadiranPct ?? $existing?->kehadiran ?? 100), 1);

            $akhir = round(($f * $bobot['f'] + $sm * $bobot['s'] + $t * $bobot['t'] + $h * $bobot['h']) / 100, 1);

            return [
                'siswa_id'  => $s->id,
                'nisn'      => $s->nisn ?? $s->nis ?? '-',
                'nama'      => $s->nama,
                'formatif'  => $f,
                'sumatif'   => $sm,
                'tugas'     => $t,
                'kehadiran' => $h,
                'akhir'     => $akhir,
            ];
        })->all();
    }
}

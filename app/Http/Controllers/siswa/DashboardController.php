<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\JadwalPelajaran;
use App\Models\Nilai;
use App\Models\PengampuKelas;
use App\Models\PengumpulanTugas;
use App\Models\Pengumuman;
use App\Models\PercobaanUjian;
use App\Models\Presensi;
use App\Models\Siswa;
use App\Models\Tugas;
use App\Models\Ujian;

class DashboardController extends Controller
{
    public function index()
    {
        $siswa = auth()->user()->siswa()->with('kelas')->first();
        abort_if(! $siswa, 403, 'Akun ini belum terhubung ke data siswa.');

        $kelasId = $siswa->kelas_id;
        $pengampuIds = $kelasId ? PengampuKelas::where('kelas_id', $kelasId)->pluck('id') : collect();

        $semuaTugas = $pengampuIds->isNotEmpty()
            ? Tugas::with('pengampuKelas.mataPelajaran')->whereIn('pengampu_kelas_id', $pengampuIds)->orderBy('tenggat')->get()
            : collect();
        $sudahKumpulIds = PengumpulanTugas::where('siswa_id', $siswa->id)->pluck('tugas_id')->all();

        $tugasAktif = $semuaTugas->filter(fn ($t) => ! in_array($t->id, $sudahKumpulIds) && $t->tenggat->isFuture());

        $totalPresensi = Presensi::where('siswa_id', $siswa->id)->count();
        $hadirCount = Presensi::where('siswa_id', $siswa->id)->where('status', 'hadir')->count();
        $persenHadir = $totalPresensi > 0 ? round(($hadirCount / $totalPresensi) * 100) . '%' : '100%';

        $ujianMendatang = $pengampuIds->isNotEmpty()
            ? Ujian::whereIn('pengampu_kelas_id', $pengampuIds)
                ->where('status', 'terbit')
                ->where('selesai_pada', '>=', now())
                ->count()
            : 0;

        $rataNilai = Nilai::where('siswa_id', $siswa->id)->whereNotNull('nilai_akhir')->avg('nilai_akhir');
        if ($rataNilai === null) {
            $rataNilai = PercobaanUjian::where('siswa_id', $siswa->id)->whereNotNull('nilai')->avg('nilai');
        }
        $rataText = $rataNilai !== null ? number_format((float) $rataNilai, 1, ',', '.') : '–';

        $stat = [
            ['Tugas Aktif', (string) $tugasAktif->count(), 'fa-book-open'],
            ['Kehadiran', $persenHadir, 'fa-user-check'],
            ['Ujian Mendatang', (string) $ujianMendatang, 'fa-file-pen'],
            ['Rata-rata Nilai', $rataText, 'fa-chart-line'],
        ];

        $hariList = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        $jadwalRaw = $pengampuIds->isNotEmpty()
            ? JadwalPelajaran::with(['pengampuKelas.mataPelajaran', 'pengampuKelas.guru'])
                ->whereIn('pengampu_kelas_id', $pengampuIds)
                ->orderBy('jam_mulai')
                ->get()
            : collect();

        $jadwal = [];
        foreach ($hariList as $idx => $namaHari) {
            $hariNum = (string) ($idx + 1);
            $items = $jadwalRaw->filter(fn ($j) => $j->hari === $namaHari || (string) $j->hari === $hariNum);
            $jadwal[$namaHari] = $items->map(fn ($j) => [
                substr($j->jam_mulai, 0, 5) . '–' . substr($j->jam_selesai, 0, 5),
                $j->pengampuKelas->mataPelajaran->nama ?? '-',
                $j->pengampuKelas->guru->nama ?? '-',
                $j->ruangan ?: '-',
            ])->values()->all();
        }

        $todo = $tugasAktif->take(4)->map(function ($t) {
            $hariSisa = (int) now()->startOfDay()->diffInDays($t->tenggat->copy()->startOfDay(), false);
            $badge = $hariSisa <= 1 ? 'bad' : ($hariSisa <= 3 ? 'warn' : 'info');
            $tag = $hariSisa <= 0 ? 'Hari ini' : "H-{$hariSisa}";
            return [
                $t->judul,
                $t->pengampuKelas->mataPelajaran->nama ?? '-',
                $t->tenggat->format('d M, H.i'),
                $tag,
                $badge,
            ];
        })->values()->all();

        $info = Pengumuman::where('status', 'Terbit')
            ->where(fn ($q) => $q->whereNull('kelas_id')->orWhere('kelas_id', $kelasId))
            ->latest()
            ->take(5)
            ->get()
            ->map(fn ($p) => [
                $p->judul,
                $p->isi ? \Illuminate\Support\Str::limit(strip_tags((string) $p->isi), 120) : ($p->gambar ? 'Lihat poster pengumuman di halaman utama.' : '-'),
                ($p->tanggal_terbit ?? $p->created_at)->diffForHumans(),
            ])->all();

        $hariIni = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Senin'][now()->dayOfWeekIso - 1];
        $namaKelas = $siswa->kelas->nama ?? '-';

        return view('siswa.dashboard', compact('stat', 'jadwal', 'todo', 'info', 'hariIni', 'namaKelas'));
    }
}

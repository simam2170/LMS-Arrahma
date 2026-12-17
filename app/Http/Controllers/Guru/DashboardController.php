<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use App\Models\JadwalPelajaran;
use App\Models\Materi;
use App\Models\MateriSelesai;
use App\Models\PengajuanIzin;
use App\Models\PengampuKelas;
use App\Models\PengumpulanTugas;
use App\Models\Siswa;
use App\Models\Tugas;
use App\Models\Ujian;

class DashboardController extends Controller
{
    public function index()
    {
        $guru = auth()->user()->guru;
        abort_if(! $guru, 403, 'Akun ini belum terhubung ke data guru.');

        $pengampu = PengampuKelas::with(['kelas', 'mataPelajaran'])
            ->where('guru_id', $guru->id)
            ->get();

        $pengampuIds = $pengampu->pluck('id');
        $kelasIds = $pengampu->pluck('kelas_id')
            ->merge($guru->kelas()->pluck('id'))
            ->unique()
            ->values();

        // Hitung tugas yang perlu dikoreksi
        $tugasIds = Tugas::whereIn('pengampu_kelas_id', $pengampuIds)->pluck('id');
        $perluDikoreksiCount = PengumpulanTugas::whereIn('tugas_id', $tugasIds)
            ->where('status', 'menunggu')
            ->count();

        $ujianAktifCount = Ujian::whereIn('pengampu_kelas_id', $pengampuIds)
            ->where('status', 'terbit')
            ->where('selesai_pada', '>=', now())
            ->count();

        $izinMenungguCount = PengajuanIzin::where('status', 'menunggu')
            ->whereHas('siswa', fn ($q) => $q->whereIn('kelas_id', $kelasIds))
            ->count();

        $stat = [
            ['Kelas Diampu', (string) $pengampu->count(), 'fa-users'],
            ['Perlu Dikoreksi', (string) $perluDikoreksiCount, 'fa-pen-to-square'],
            ['Ujian Aktif', (string) $ujianAktifCount, 'fa-file-pen'],
            ['Izin Menunggu', (string) $izinMenungguCount, 'fa-envelope-open-text'],
        ];

        $hariList = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        $jadwalRaw = JadwalPelajaran::with(['pengampuKelas.mataPelajaran', 'pengampuKelas.kelas'])
            ->whereIn('pengampu_kelas_id', $pengampuIds)
            ->orderBy('jam_mulai')
            ->get();

        $jadwal = [];
        foreach ($hariList as $idx => $namaHari) {
            $hariNum = (string) ($idx + 1);
            $items = $jadwalRaw->filter(fn ($j) => $j->hari === $namaHari || (string) $j->hari === $hariNum);
            $jadwal[$namaHari] = $items->map(fn ($j) => [
                substr($j->jam_mulai, 0, 5) . '–' . substr($j->jam_selesai, 0, 5),
                $j->pengampuKelas->mataPelajaran->nama ?? '-',
                $j->pengampuKelas->kelas->nama ?? '-',
                $j->ruangan ?: '-',
            ])->values()->all();
        }

        $koreksi = Tugas::with(['pengampuKelas.kelas'])
            ->whereIn('pengampu_kelas_id', $pengampuIds)
            ->whereHas('pengumpulanTugas', fn ($q) => $q->where('status', 'menunggu'))
            ->withCount(['pengumpulanTugas as menunggu_count' => fn ($q) => $q->where('status', 'menunggu')])
            ->latest()
            ->take(5)
            ->get()
            ->map(fn ($t) => [
                $t->judul,
                $t->pengampuKelas->kelas->nama ?? '-',
                $t->menunggu_count . ' belum dinilai',
            ])->all();

        $kelas = $pengampu->map(function ($p) {
            $jumlahSiswa = Siswa::where('kelas_id', $p->kelas_id)->count();
            $materiQuery = Materi::where('pengampu_kelas_id', $p->id)->tampil();
            $jumlahMateri = $materiQuery->count();
            $materiIds = $materiQuery->pluck('id');
            $materiTerakhir = Materi::where('pengampu_kelas_id', $p->id)->latest()->first();

            $persen = 0;
            if ($jumlahSiswa > 0 && $jumlahMateri > 0) {
                $selesai = MateriSelesai::whereIn('materi_id', $materiIds)->count();
                $persen = min(100, (int) round(($selesai / ($jumlahSiswa * $jumlahMateri)) * 100));
            }

            return [
                ($p->kelas->nama ?? '-') . ' · ' . ($p->mataPelajaran->nama ?? '-'),
                $persen,
                $materiTerakhir ? $materiTerakhir->bab : 'Belum ada materi',
            ];
        })->all();

        $hari = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Senin'][now()->dayOfWeekIso - 1];

        return view('guru.dashboard', compact('stat', 'jadwal', 'koreksi', 'kelas', 'hari'));
    }
}

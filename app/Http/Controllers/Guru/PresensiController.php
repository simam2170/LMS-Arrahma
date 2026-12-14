<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\{Kelas, Presensi, SesiPresensi, Siswa};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PresensiController extends Controller
{
    // guru_id merujuk ke id tabel gurus (lewat relasi guru() di model User)
    private function guruId(): int
    {
        $guru = auth()->user()->guru;
        abort_if(! $guru, 403, 'Akun ini belum terhubung ke data guru.');
        return $guru->id;
    }

    public function index()
    {
        $kelas = Kelas::orderBy('nama')->get();

        $sesiAktif = SesiPresensi::where('guru_id', $this->guruId())
            ->where('status', 'buka')
            ->where('berakhir_pada', '>', now())
            ->latest()->first();

        $izin = [ // masih dummy
            ['Dimas Pratama', 'Sakit', '09 Des', 'Demam, ada surat dokter'],
            ['Eka Lestari', 'Izin', '09 Des', 'Acara keluarga'],
        ];

        return view('guru.presensi', compact('kelas', 'sesiAktif', 'izin'));
    }

    public function buka(Request $request)
    {
        $data = $request->validate([
            'kelas_id'     => 'required|exists:kelas,id',
            'pertemuan_ke' => 'required|integer|min:1',
            'durasi_menit' => 'required|integer|min:1|max:180',
        ]);

        $guruId = $this->guruId();

        $sesi = DB::transaction(function () use ($data, $guruId) {
            // tutup sesi lain yang masih terbuka milik guru ini
            SesiPresensi::where('guru_id', $guruId)
                ->where('status', 'buka')->update(['status' => 'tutup']);

            do {
                $kode = strtoupper(Str::random(6));
            } while (SesiPresensi::where('kode', $kode)->where('status', 'buka')->exists());

            $sesi = SesiPresensi::create([
                'kelas_id'      => $data['kelas_id'],
                'guru_id'       => $guruId,
                'pertemuan'     => $data['pertemuan_ke'],
                'kode'          => $kode,
                'mulai_pada'    => now(),
                'berakhir_pada' => now()->addMinutes((int) $data['durasi_menit']),
                'status'        => 'buka',
            ]);

            $rows = Siswa::where('kelas_id', $data['kelas_id'])->pluck('id')->map(fn ($id) => [
                'sesi_presensi_id' => $sesi->id,
                'siswa_id'         => $id,
                'status'           => 'alpa',
                'waktu_absen'      => null,
                'created_at'       => now(),
                'updated_at'       => now(),
            ])->all();

            if ($rows) {
                Presensi::insert($rows);
            }

            return $sesi;
        });

        return response()->json(['sesi_id' => $sesi->id]);
    }

    public function data(SesiPresensi $sesi)
    {
        $this->otorisasi($sesi);
        $this->tutupJikaHabis($sesi);

        $presensis = $sesi->presensis()->with('siswa:id,nama')->get()
            ->sortBy(fn ($p) => $p->siswa->nama)->values();

        return response()->json([
            'aktif'      => $sesi->aktif(),
            'kode'       => $sesi->kode,
            'sisa_detik' => $sesi->aktif() ? (int) now()->diffInSeconds($sesi->berakhir_pada) : 0,
            'rekap'      => [
                'hadir' => $presensis->where('status', 'hadir')->count(),
                'izin'  => $presensis->where('status', 'izin')->count(),
                'sakit' => $presensis->where('status', 'sakit')->count(),
                'alpa'  => $presensis->where('status', 'alpa')->count(),
            ],
            'siswa' => $presensis->map(fn ($p) => [
                'id'     => $p->siswa_id,
                'nama'   => $p->siswa->nama,
                'status' => $p->status,
                'jam'    => $p->waktu_absen?->format('H:i'),
            ]),
        ]);
    }

    public function tutup(SesiPresensi $sesi)
    {
        $this->otorisasi($sesi);
        $sesi->update(['status' => 'tutup']);
        return response()->json(['ok' => true]);
    }

    public function ubah(Request $request, SesiPresensi $sesi, Siswa $siswa)
    {
        $this->otorisasi($sesi);
        $status = $request->validate(['status' => 'required|in:hadir,izin,sakit,alpa'])['status'];

        Presensi::where('sesi_presensi_id', $sesi->id)->where('siswa_id', $siswa->id)->update([
            'status'      => $status,
            'waktu_absen' => $status === 'hadir' ? now() : null,
        ]);

        return response()->json(['ok' => true]);
    }

    private function otorisasi(SesiPresensi $sesi): void
    {
        abort_unless($sesi->guru_id === $this->guruId(), 403);
    }

    private function tutupJikaHabis(SesiPresensi $sesi): void
    {
        if ($sesi->status === 'buka' && $sesi->berakhir_pada->isPast()) {
            $sesi->update(['status' => 'tutup']);
        }
    }
}
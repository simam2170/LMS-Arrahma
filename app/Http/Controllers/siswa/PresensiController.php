<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\PengajuanIzin;
use App\Models\Presensi;
use App\Models\SesiPresensi;
use App\Models\Siswa;
use Illuminate\Http\Request;

class PresensiController extends Controller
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

        $sesiAktif = $siswa->kelas_id
            ? SesiPresensi::with('guru')
                ->where('kelas_id', $siswa->kelas_id)
                ->where('status', 'buka')
                ->where('berakhir_pada', '>', now())
                ->latest()
                ->first()
            : null;

        $riwayat = Presensi::with(['sesiPresensi.guru', 'sesiPresensi.kelas'])
            ->where('siswa_id', $siswa->id)
            ->latest()
            ->get();

        $izinRiwayat = PengajuanIzin::where('siswa_id', $siswa->id)->latest()->get();

        return view('siswa.presensi', compact('sesiAktif', 'riwayat', 'izinRiwayat'));
    }

    public function absen(Request $request)
    {
        $request->validate(['kode' => 'required|string|size:6'], [
            'kode.required' => 'Kode sesi wajib diisi.',
            'kode.size'     => 'Kode sesi harus 6 karakter.',
        ]);

        $siswa = $this->siswa();

        $sesi = SesiPresensi::where('kode', strtoupper($request->kode))
            ->where('kelas_id', $siswa->kelas_id)
            ->where('status', 'buka')
            ->where('berakhir_pada', '>', now())
            ->first();

        if (! $sesi) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Kode salah atau sesi sudah ditutup.'], 422);
            }
            return back()->withErrors(['kode' => 'Kode salah atau sesi sudah ditutup.']);
        }

        $presensi = Presensi::where('sesi_presensi_id', $sesi->id)
            ->where('siswa_id', $siswa->id)
            ->first();

        if ($presensi && $presensi->status === 'hadir') {
            $jam = $presensi->waktu_absen?->format('H:i') ?? now()->format('H:i');
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Kamu sudah check-in pada sesi ini.', 'jam' => $jam]);
            }
            return back()->with('success', "Kamu sudah check-in pada pukul {$jam}.");
        }

        $waktu = now();
        if ($presensi) {
            if ($presensi->status === 'alpa') {
                $presensi->update(['status' => 'hadir', 'waktu_absen' => $waktu]);
            }
        } else {
            Presensi::create([
                'sesi_presensi_id' => $sesi->id,
                'siswa_id'         => $siswa->id,
                'status'           => 'hadir',
                'waktu_absen'      => $waktu,
            ]);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Presensi berhasil dicatat.',
                'jam'     => $waktu->format('H:i'),
            ]);
        }

        return back()->with('success', 'Presensi berhasil dicatat.');
    }

    public function ajukanIzin(Request $request)
    {
        $siswa = $this->siswa();

        $data = $request->validate([
            'jenis'      => ['required', 'in:Sakit,Izin,sakit,izin'],
            'tanggal'    => ['required', 'date'],
            'keterangan' => ['required', 'string', 'max:2000'],
            'surat'      => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
        ], [
            'jenis.required'      => 'Jenis pengajuan wajib dipilih.',
            'tanggal.required'    => 'Tanggal wajib diisi.',
            'keterangan.required' => 'Keterangan wajib diisi.',
            'surat.mimes'         => 'Surat harus berupa gambar (JPG/PNG) atau PDF.',
            'surat.max'           => 'Ukuran surat maksimal 5 MB.',
        ]);

        $path = $request->hasFile('surat')
            ? $request->file('surat')->store('izin', 'local')
            : null;

        PengajuanIzin::create([
            'siswa_id'   => $siswa->id,
            'jenis'      => strtolower($data['jenis']),
            'tanggal'    => $data['tanggal'],
            'keterangan' => $data['keterangan'],
            'foto_surat' => $path,
            'status'     => 'menunggu',
        ]);

        return back()->with('success', 'Pengajuan izin/sakit berhasil dikirim dan menunggu persetujuan guru.');
    }
}

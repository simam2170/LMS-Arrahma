<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JadwalUjian;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\PaketUjian;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class UjianController extends Controller
{
    public function index()
    {
        $daftar = PaketUjian::with('tahunAjaran')
            ->withCount('jadwal')
            ->orderByDesc('tanggal_mulai')
            ->get();

        return view('admin.ujian.index', compact('daftar'));
    }

    public function create()
    {
        $daftarTahun = TahunAjaran::orderByDesc('aktif')->orderByDesc('tanggal_mulai')->get();
        return view('admin.ujian.create', compact('daftarTahun'));
    }

    public function store(Request $request)
    {
        $data = $this->validatePaket($request);
        PaketUjian::create($data);

        return redirect()->route('admin.ujian.index')->with('success', 'Paket ujian berhasil ditambahkan.');
    }

    public function edit(PaketUjian $ujian)
    {
        $daftarTahun = TahunAjaran::orderByDesc('aktif')->orderByDesc('tanggal_mulai')->get();
        return view('admin.ujian.edit', compact('ujian', 'daftarTahun'));
    }

    public function update(Request $request, PaketUjian $ujian)
    {
        $data = $this->validatePaket($request);
        $ujian->update($data);

        return redirect()->route('admin.ujian.index')->with('success', 'Paket ujian berhasil diperbarui.');
    }

    public function destroy(PaketUjian $ujian)
    {
        $ujian->delete();
        return redirect()->route('admin.ujian.index')->with('success', 'Paket ujian berhasil dihapus.');
    }

    public function jadwalIndex(PaketUjian $ujian)
    {
        $ujian->load('tahunAjaran');
        $daftar = $ujian->jadwal()->with(['rombel', 'mapel'])->orderBy('tanggal')->orderBy('jam_mulai')->get();
        $daftarRombel = Kelas::orderBy('tingkat')->orderBy('nama')->get();
        $daftarMapel  = MataPelajaran::orderBy('nama')->get();

        return view('admin.ujian.jadwal', compact('ujian', 'daftar', 'daftarRombel', 'daftarMapel'));
    }

    public function jadwalStore(Request $request, PaketUjian $ujian)
    {
        $data = $this->validateSesi($request, $ujian);
        $data['paket_ujian_id'] = $ujian->id;

        JadwalUjian::create($data);

        return redirect()->route('admin.ujian.jadwal.index', $ujian)->with('success', 'Sesi ujian berhasil ditambahkan.');
    }

    public function jadwalEdit(JadwalUjian $sesi)
    {
        $ujian = $sesi->paketUjian;
        $daftarRombel = Kelas::orderBy('tingkat')->orderBy('nama')->get();
        $daftarMapel  = MataPelajaran::orderBy('nama')->get();

        return view('admin.ujian.jadwal-edit', compact('sesi', 'ujian', 'daftarRombel', 'daftarMapel'));
    }

    public function jadwalUpdate(Request $request, JadwalUjian $sesi)
    {
        $ujian = $sesi->paketUjian;
        $data = $this->validateSesi($request, $ujian);
        $sesi->update($data);

        return redirect()->route('admin.ujian.jadwal.index', $ujian)->with('success', 'Sesi ujian berhasil diperbarui.');
    }

    public function jadwalDestroy(JadwalUjian $sesi)
    {
        $ujian = $sesi->paketUjian;
        $sesi->delete();

        return redirect()->route('admin.ujian.jadwal.index', $ujian)->with('success', 'Sesi ujian berhasil dihapus.');
    }

    public function jadwalToken(JadwalUjian $sesi)
    {
        $sesi->update(['token' => strtoupper(Str::random(6))]);
        return back()->with('success', "Token untuk sesi {$sesi->mapel->nama} ({$sesi->rombel->nama}) diperbarui: {$sesi->token}");
    }

    public function jadwalTokenSemua(PaketUjian $ujian)
    {
        foreach ($ujian->jadwal as $sesi) {
            if (! $sesi->token) {
                $sesi->update(['token' => strtoupper(Str::random(6))]);
            }
        }

        return back()->with('success', 'Token untuk semua sesi berhasil dibuat.');
    }

    public function token(Request $request)
    {
        $daftarUjian  = PaketUjian::orderByDesc('tanggal_mulai')->get();
        $daftarRombel = Kelas::orderBy('tingkat')->orderBy('nama')->get();

        $ujian  = $request->filled('ujian_id') ? PaketUjian::find($request->query('ujian_id')) : null;
        $rombel = $request->filled('rombel_id') ? Kelas::find($request->query('rombel_id')) : null;

        $daftarSesi = collect();
        $daftarSiswa = collect();

        if ($ujian && $rombel) {
            $daftarSesi = JadwalUjian::with('mapel')
                ->where('paket_ujian_id', $ujian->id)
                ->where('rombel_id', $rombel->id)
                ->orderBy('tanggal')
                ->orderBy('jam_mulai')
                ->get();

            $daftarSiswa = Siswa::with('user')
                ->where('kelas_id', $rombel->id)
                ->orderBy('nama')
                ->get();
        }

        return view('admin.ujian.kartu', compact('daftarUjian', 'daftarRombel', 'ujian', 'rombel', 'daftarSesi', 'daftarSiswa'));
    }

    private function validatePaket(Request $request): array
    {
        return $request->validate([
            'nama'            => ['required', 'string', 'max:150'],
            'jenis'           => ['required', 'in:UTS,UAS,Ujian Sekolah'],
            'tahun_ajaran_id' => ['required', 'exists:tahun_ajarans,id'],
            'tanggal_mulai'   => ['required', 'date'],
            'tanggal_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
        ], [
            'nama.required'                  => 'Nama ujian wajib diisi.',
            'tahun_ajaran_id.required'       => 'Semester wajib dipilih.',
            'tanggal_mulai.required'         => 'Tanggal mulai wajib diisi.',
            'tanggal_selesai.required'       => 'Tanggal selesai wajib diisi.',
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai harus setelah atau sama dengan tanggal mulai.',
        ]);
    }

    private function validateSesi(Request $request, PaketUjian $ujian): array
    {
        return $request->validate([
            'rombel_id'   => ['required', 'exists:kelas,id'],
            'mapel_id'    => ['required', 'exists:mata_pelajarans,id'],
            'tanggal'     => ['required', 'date', 'after_or_equal:' . $ujian->tanggal_mulai->format('Y-m-d'), 'before_or_equal:' . $ujian->tanggal_selesai->format('Y-m-d')],
            'jam_mulai'   => ['required', 'date_format:H:i'],
            'jam_selesai' => ['required', 'date_format:H:i', 'after:jam_mulai'],
            'ruang'       => ['nullable', 'string', 'max:50'],
        ], [
            'rombel_id.required'   => 'Rombel wajib dipilih.',
            'mapel_id.required'    => 'Mata pelajaran wajib dipilih.',
            'tanggal.required'     => 'Tanggal wajib diisi.',
            'jam_mulai.required'   => 'Jam mulai wajib diisi.',
            'jam_selesai.required' => 'Jam selesai wajib diisi.',
            'jam_selesai.after'    => 'Jam selesai harus lebih besar dari jam mulai.',
        ]);
    }
}

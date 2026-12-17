<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\NilaiSemester;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;

class NilaiController extends Controller
{
    public function index(Request $request)
    {
        $daftarTahun  = TahunAjaran::orderByDesc('aktif')->orderByDesc('tanggal_mulai')->get();
        $daftarRombel = Kelas::orderBy('tingkat')->orderBy('nama')->get();

        $tahunId  = $request->has('tahun_ajaran_id')
            ? $request->query('tahun_ajaran_id')
            : ($daftarTahun->firstWhere('aktif', true)?->id ?? '');
        $rombelId = $request->query('rombel_id');

        $daftar = NilaiSemester::with(['siswa.user', 'siswa.kelas', 'mapel', 'tahunAjaran'])
            ->when($tahunId, fn ($q) => $q->where('tahun_ajaran_id', $tahunId))
            ->when($rombelId, fn ($q) => $q->whereHas('siswa', fn ($s) => $s->where('kelas_id', $rombelId)))
            ->latest()
            ->get();

        return view('admin.nilai.index', compact('daftar', 'daftarTahun', 'daftarRombel', 'tahunId'));
    }

    public function create()
    {
        $daftarSiswa = Siswa::with(['user', 'kelas'])->orderBy('nama')->get();
        $daftarMapel = MataPelajaran::orderBy('nama')->get();
        $daftarTahun = TahunAjaran::orderByDesc('aktif')->orderByDesc('tanggal_mulai')->get();

        return view('admin.nilai.create', compact('daftarSiswa', 'daftarMapel', 'daftarTahun'));
    }

    public function store(Request $request)
    {
        $data = $this->validateInput($request);
        $data['akhir'] = NilaiSemester::hitungAkhir((float) $data['tugas'], (float) $data['uts'], (float) $data['uas']);

        NilaiSemester::updateOrCreate(
            [
                'siswa_id'        => $data['siswa_id'],
                'mapel_id'        => $data['mapel_id'],
                'tahun_ajaran_id' => $data['tahun_ajaran_id'],
            ],
            [
                'tugas' => $data['tugas'],
                'uts'   => $data['uts'],
                'uas'   => $data['uas'],
                'akhir' => $data['akhir'],
            ]
        );

        return redirect()->route('admin.nilai.index')->with('success', 'Nilai semester berhasil disimpan.');
    }

    public function edit(NilaiSemester $nilai)
    {
        $daftarSiswa = Siswa::with(['user', 'kelas'])->orderBy('nama')->get();
        $daftarMapel = MataPelajaran::orderBy('nama')->get();
        $daftarTahun = TahunAjaran::orderByDesc('aktif')->orderByDesc('tanggal_mulai')->get();

        return view('admin.nilai.edit', compact('nilai', 'daftarSiswa', 'daftarMapel', 'daftarTahun'));
    }

    public function update(Request $request, NilaiSemester $nilai)
    {
        $data = $this->validateInput($request);
        $data['akhir'] = NilaiSemester::hitungAkhir((float) $data['tugas'], (float) $data['uts'], (float) $data['uas']);

        $nilai->update($data);

        return redirect()->route('admin.nilai.index')->with('success', 'Nilai semester berhasil diperbarui.');
    }

    public function destroy(NilaiSemester $nilai)
    {
        $nilai->delete();
        return redirect()->route('admin.nilai.index')->with('success', 'Data nilai berhasil dihapus.');
    }

    private function validateInput(Request $request): array
    {
        return $request->validate([
            'siswa_id'        => ['required', 'exists:siswas,id'],
            'mapel_id'        => ['required', 'exists:mata_pelajarans,id'],
            'tahun_ajaran_id' => ['required', 'exists:tahun_ajarans,id'],
            'tugas'           => ['required', 'numeric', 'min:0', 'max:100'],
            'uts'             => ['required', 'numeric', 'min:0', 'max:100'],
            'uas'             => ['required', 'numeric', 'min:0', 'max:100'],
        ], [
            'siswa_id.required'        => 'Siswa wajib dipilih.',
            'mapel_id.required'        => 'Mata pelajaran wajib dipilih.',
            'tahun_ajaran_id.required' => 'Semester wajib dipilih.',
            'tugas.required'           => 'Nilai tugas wajib diisi.',
            'uts.required'             => 'Nilai UTS wajib diisi.',
            'uas.required'             => 'Nilai UAS wajib diisi.',
        ]);
    }
}

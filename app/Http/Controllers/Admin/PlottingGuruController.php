<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\PengampuKelas;
use Illuminate\Http\Request;

class PlottingGuruController extends Controller
{
    public function index()
    {
        $daftar = PengampuKelas::with(['kelas', 'mataPelajaran', 'guru.user'])
            ->withCount('jadwal')
            ->get()
            ->sortBy(fn ($p) => ($p->kelas->nama ?? '') . '|' . ($p->mataPelajaran->nama ?? ''))
            ->values();

        return view('admin.plotting-guru.index', compact('daftar'));
    }

    public function create()
    {
        $daftarRombel = Kelas::with('tahunAjaran')->orderBy('tingkat')->orderBy('nama')->get();
        $daftarMapel  = MataPelajaran::orderBy('nama')->get();
        $daftarGuru   = Guru::with('user')->orderBy('nama')->get();

        return view('admin.plotting-guru.create', compact('daftarRombel', 'daftarMapel', 'daftarGuru'));
    }

    public function store(Request $request)
    {
        $data = $this->validateInput($request);

        PengampuKelas::create([
            'kelas_id'          => $data['rombel_id'],
            'mata_pelajaran_id' => $data['mapel_id'],
            'guru_id'           => $data['guru_id'],
        ]);

        return redirect()->route('admin.plotting-guru.index')->with('success', 'Plotting guru berhasil ditambahkan.');
    }

    public function edit(PengampuKelas $plotting)
    {
        $daftarRombel = Kelas::with('tahunAjaran')->orderBy('tingkat')->orderBy('nama')->get();
        $daftarMapel  = MataPelajaran::orderBy('nama')->get();
        $daftarGuru   = Guru::with('user')->orderBy('nama')->get();

        return view('admin.plotting-guru.edit', compact('plotting', 'daftarRombel', 'daftarMapel', 'daftarGuru'));
    }

    public function update(Request $request, PengampuKelas $plotting)
    {
        $data = $this->validateInput($request, $plotting->id);

        $plotting->update([
            'kelas_id'          => $data['rombel_id'],
            'mata_pelajaran_id' => $data['mapel_id'],
            'guru_id'           => $data['guru_id'],
        ]);

        return redirect()->route('admin.plotting-guru.index')->with('success', 'Plotting guru berhasil diperbarui.');
    }

    public function destroy(PengampuKelas $plotting)
    {
        $plotting->delete();
        return redirect()->route('admin.plotting-guru.index')->with('success', 'Plotting guru berhasil dihapus.');
    }

    private function validateInput(Request $request, ?int $ignoreId = null): array
    {
        $data = $request->validate([
            'rombel_id' => ['required', 'exists:kelas,id'],
            'mapel_id'  => ['required', 'exists:mata_pelajarans,id'],
            'guru_id'   => ['required', 'exists:gurus,id'],
        ], [
            'rombel_id.required' => 'Rombel wajib dipilih.',
            'mapel_id.required'  => 'Mata pelajaran wajib dipilih.',
            'guru_id.required'   => 'Guru pengampu wajib dipilih.',
        ]);

        $duplikat = PengampuKelas::where('kelas_id', $data['rombel_id'])
            ->where('mata_pelajaran_id', $data['mapel_id'])
            ->where('guru_id', $data['guru_id'])
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists();

        if ($duplikat) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'guru_id' => 'Kombinasi rombel, mata pelajaran, dan guru ini sudah ada.',
            ]);
        }

        return $data;
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\TahunAjaran;
use App\Models\User;
use Illuminate\Http\Request;

class RombelController extends Controller
{
    public function index()
    {
        $daftar = Kelas::with(['tahunAjaran', 'waliKelas'])
            ->orderBy('tingkat')
            ->orderBy('nama')
            ->get();

        return view('admin.rombel.index', compact('daftar'));
    }

    public function create()
    {
        $daftarTahun = TahunAjaran::orderByDesc('aktif')->orderByDesc('tanggal_mulai')->get();
        $daftarGuru  = User::where('role', 'guru')->orderBy('name')->get();

        return view('admin.rombel.create', compact('daftarTahun', 'daftarGuru'));
    }

    public function store(Request $request)
    {
        $data = $this->validateInput($request);
        Kelas::create($data);

        return redirect()->route('admin.rombel.index')->with('success', 'Rombel berhasil ditambahkan.');
    }

    public function edit(Kelas $rombel)
    {
        $daftarTahun = TahunAjaran::orderByDesc('aktif')->orderByDesc('tanggal_mulai')->get();
        $daftarGuru  = User::where('role', 'guru')->orderBy('name')->get();

        return view('admin.rombel.edit', compact('rombel', 'daftarTahun', 'daftarGuru'));
    }

    public function update(Request $request, Kelas $rombel)
    {
        $data = $this->validateInput($request, $rombel->id);
        $rombel->update($data);

        return redirect()->route('admin.rombel.index')->with('success', 'Rombel berhasil diperbarui.');
    }

    public function destroy(Kelas $rombel)
    {
        if ($rombel->siswas()->exists() || $rombel->pengampuKelas()->exists()) {
            return back()->with('error', 'Rombel tidak dapat dihapus karena masih memiliki siswa atau jadwal mengajar.');
        }

        $rombel->delete();
        return redirect()->route('admin.rombel.index')->with('success', 'Rombel berhasil dihapus.');
    }

    private function validateInput(Request $request, ?int $ignoreId = null): array
    {
        $data = $request->validate([
            'tahun_ajaran_id' => ['required', 'exists:tahun_ajarans,id'],
            'nama'            => ['required', 'string', 'max:50'],
            'tingkat'         => ['required', 'in:X,XI,XII'],
            'jurusan'         => ['nullable', 'string', 'max:50'],
            'wali_kelas_id'   => ['nullable', 'exists:users,id'],
        ], [
            'tahun_ajaran_id.required' => 'Tahun ajaran wajib dipilih.',
            'nama.required'            => 'Nama rombel wajib diisi.',
            'tingkat.required'         => 'Tingkat wajib dipilih.',
        ]);

        if (! empty($data['wali_kelas_id'])) {
            $sudahWali = Kelas::where('tahun_ajaran_id', $data['tahun_ajaran_id'])
                ->where('wali_kelas_id', $data['wali_kelas_id'])
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists();

            if ($sudahWali) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'wali_kelas_id' => 'Guru tersebut sudah menjadi wali kelas di rombel lain pada semester ini.',
                ]);
            }
        }

        $tahun = TahunAjaran::find($data['tahun_ajaran_id']);
        $data['tahun_ajaran'] = $tahun?->nama;
        $data['wali_guru_id'] = ! empty($data['wali_kelas_id'])
            ? Guru::where('user_id', $data['wali_kelas_id'])->value('id')
            : null;

        return $data;
    }
}

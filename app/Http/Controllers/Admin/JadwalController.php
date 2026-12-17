<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Jadwal;
use App\Models\JadwalPelajaran;
use App\Models\Kelas;
use App\Models\PengampuKelas;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class JadwalController extends Controller
{
    public function index(Request $request)
    {
        $rombelId = $request->query('rombel_id');
        $daftarRombel = Kelas::orderBy('tingkat')->orderBy('nama')->get();

        $daftar = Jadwal::with(['pengampuKelas.kelas', 'pengampuKelas.mataPelajaran', 'pengampuKelas.guru.user'])
            ->when($rombelId, fn ($q) => $q->whereHas('pengampuKelas', fn ($p) => $p->where('kelas_id', $rombelId)))
            ->orderBy('hari')
            ->orderBy('jam_mulai')
            ->get();

        return view('admin.jadwal.index', compact('daftar', 'daftarRombel'));
    }

    public function create()
    {
        $daftarPlotting = PengampuKelas::with(['kelas', 'mataPelajaran', 'guru.user'])->get();
        return view('admin.jadwal.create', compact('daftarPlotting'));
    }

    public function store(Request $request)
    {
        $data = $this->validateAndCheckConflict($request);

        JadwalPelajaran::create([
            'pengampu_kelas_id' => $data['plotting_id'],
            'hari'              => Jadwal::HARI[(int) $data['hari']] ?? $data['hari'],
            'jam_mulai'         => $data['jam_mulai'],
            'jam_selesai'       => $data['jam_selesai'],
            'ruangan'           => $data['ruang'] ?: null,
        ]);

        return redirect()->route('admin.jadwal.index')->with('success', 'Jadwal pelajaran berhasil ditambahkan.');
    }

    public function edit(Jadwal $jadwal)
    {
        // Normalisasi nilai hari agar dropdown angka (1..6) terpilih meski data lama tersimpan sebagai nama hari
        $hariIndex = array_search($jadwal->hari, Jadwal::HARI, true);
        if ($hariIndex !== false) {
            $jadwal->hari = (string) $hariIndex;
        }

        $daftarPlotting = PengampuKelas::with(['kelas', 'mataPelajaran', 'guru.user'])->get();
        return view('admin.jadwal.edit', compact('jadwal', 'daftarPlotting'));
    }

    public function update(Request $request, Jadwal $jadwal)
    {
        $data = $this->validateAndCheckConflict($request, $jadwal->id);

        $jadwal->update([
            'pengampu_kelas_id' => $data['plotting_id'],
            'hari'              => Jadwal::HARI[(int) $data['hari']] ?? $data['hari'],
            'jam_mulai'         => $data['jam_mulai'],
            'jam_selesai'       => $data['jam_selesai'],
            'ruangan'           => $data['ruang'] ?: null,
        ]);

        return redirect()->route('admin.jadwal.index')->with('success', 'Jadwal pelajaran berhasil diperbarui.');
    }

    public function destroy(Jadwal $jadwal)
    {
        $jadwal->delete();
        return redirect()->route('admin.jadwal.index')->with('success', 'Jadwal pelajaran berhasil dihapus.');
    }

    private function validateAndCheckConflict(Request $request, ?int $ignoreId = null): array
    {
        $data = $request->validate([
            'plotting_id' => ['required', 'exists:pengampu_kelas,id'],
            'hari'        => ['required', 'in:1,2,3,4,5,6'],
            'jam_mulai'   => ['required', 'date_format:H:i'],
            'jam_selesai' => ['required', 'date_format:H:i', 'after:jam_mulai'],
            'ruang'       => ['nullable', 'string', 'max:50'],
        ], [
            'plotting_id.required' => 'Pelajaran wajib dipilih.',
            'hari.required'        => 'Hari wajib dipilih.',
            'jam_mulai.required'   => 'Jam mulai wajib diisi.',
            'jam_selesai.required' => 'Jam selesai wajib diisi.',
            'jam_selesai.after'    => 'Jam selesai harus lebih besar dari jam mulai.',
        ]);

        $plotting = PengampuKelas::findOrFail($data['plotting_id']);
        $namaHari = Jadwal::HARI[(int) $data['hari']];
        $kandidatHari = [(string) $data['hari'], $namaHari];

        $kandidatBentrok = JadwalPelajaran::with('pengampuKelas')
            ->whereIn('hari', $kandidatHari)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->where('jam_mulai', '<', $data['jam_selesai'] . ':00')
            ->where('jam_selesai', '>', $data['jam_mulai'] . ':00')
            ->get();

        foreach ($kandidatBentrok as $j) {
            if ($j->pengampuKelas->guru_id === $plotting->guru_id) {
                throw ValidationException::withMessages(['jam_mulai' => 'Jadwal bentrok: guru sudah mengajar di jam tersebut.']);
            }
            if ($j->pengampuKelas->kelas_id === $plotting->kelas_id) {
                throw ValidationException::withMessages(['jam_mulai' => 'Jadwal bentrok: rombel sudah memiliki pelajaran di jam tersebut.']);
            }
            if (! empty($data['ruang']) && $j->ruangan && strcasecmp($j->ruangan, $data['ruang']) === 0) {
                throw ValidationException::withMessages(['ruang' => 'Jadwal bentrok: ruangan sudah dipakai di jam tersebut.']);
            }
        }

        return $data;
    }
}

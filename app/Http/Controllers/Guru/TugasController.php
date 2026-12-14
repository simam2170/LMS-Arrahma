<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use App\Models\PengampuKelas;
use App\Models\PengumpulanTugas;
use App\Models\Siswa;
use App\Models\Tugas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class TugasController extends Controller
{
    private function guru(): Guru
    {
        $guru = auth()->user()->guru;
        abort_if(! $guru, 403, 'Akun ini belum terhubung ke data guru.');
        return $guru;
    }

    private function milikGuru(Tugas $tugas): void
    {
        abort_unless($tugas->pengampuKelas && $tugas->pengampuKelas->guru_id === $this->guru()->id, 403);
    }

    private function aturan(bool $baru): array
    {
        return [
            'pengampu_kelas_id' => ['required', Rule::exists('pengampu_kelas', 'id')->where('guru_id', $this->guru()->id)],
            'judul'             => ['required', 'string', 'max:255'],
            'deskripsi'         => ['nullable', 'string', 'max:5000'],
            'jenis'             => ['required', 'in:individu,kelompok,p5'],
            'tenggat'           => $baru ? ['required', 'date', 'after:now'] : ['required', 'date'],
        ];
    }

    public function index(Request $request)
    {
        $pengampu = PengampuKelas::with(['mataPelajaran', 'kelas'])
            ->where('guru_id', $this->guru()->id)->get();

        $tugas = Tugas::with(['pengampuKelas.mataPelajaran', 'pengampuKelas.kelas', 'rubrikTugas', 'pengumpulanTugas'])
            ->whereIn('pengampu_kelas_id', $pengampu->pluck('id'))
            ->latest()->get();

        // Tugas yang daftar pengumpulannya ditampilkan
        $aktif  = $tugas->firstWhere('id', (int) $request->query('tugas')) ?? $tugas->first();
        $siswas = collect();
        $kiriman = collect();

        if ($aktif) {
            $siswas = Siswa::where('kelas_id', $aktif->pengampuKelas->kelas_id)->get();
            // versi terbaru tiap siswa
            $kiriman = $aktif->pengumpulanTugas()->with('penilaianRubrik')
                ->orderBy('versi')->get()->keyBy('siswa_id');
        }

        return view('guru.tugas', compact('pengampu', 'tugas', 'aktif', 'siswas', 'kiriman'));
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->aturan(true) + [
            'rubrik'            => ['nullable', 'array', 'max:10'],
            'rubrik.*.kriteria' => ['nullable', 'string', 'max:150', 'required_with:rubrik.*.bobot'],
            'rubrik.*.bobot'    => ['nullable', 'integer', 'min:1', 'max:100', 'required_with:rubrik.*.kriteria'],
        ]);

        $rubrik = collect($data['rubrik'] ?? [])->filter(fn ($r) => ! empty($r['kriteria']))->values();

        if ($rubrik->isNotEmpty() && $rubrik->sum('bobot') != 100) {
            throw ValidationException::withMessages(['rubrik' => 'Total bobot rubrik harus 100.']);
        }

        $tugas = DB::transaction(function () use ($data, $rubrik) {
            $tugas = Tugas::create(collect($data)->except('rubrik')->all());
            $rubrik->each(fn ($r) => $tugas->rubrikTugas()->create($r));
            return $tugas;
        });

        return redirect()->route('guru.tugas', ['tugas' => $tugas->id])->with('success', "Tugas \"{$tugas->judul}\" dibuat.");
    }

    public function update(Request $request, Tugas $tugas)
    {
        $this->milikGuru($tugas);
        $data = $request->validate($this->aturan(false));

        if ($data['pengampu_kelas_id'] != $tugas->pengampu_kelas_id && $tugas->pengumpulanTugas()->exists()) {
            return back()->withErrors(['tugas' => 'Kelas tidak bisa diganti karena sudah ada yang mengumpulkan.']);
        }

        $tugas->update($data);

        return redirect()->route('guru.tugas', ['tugas' => $tugas->id])->with('success', 'Tugas diperbarui.');
    }

    public function destroy(Tugas $tugas)
    {
        $this->milikGuru($tugas);

        if ($tugas->pengumpulanTugas()->exists()) {
            return back()->withErrors(['tugas' => 'Tugas sudah ada yang mengumpulkan, tidak bisa dihapus.']);
        }

        $tugas->delete();

        return redirect()->route('guru.tugas')->with('success', 'Tugas dihapus.');
    }

    public function nilai(Request $request, PengumpulanTugas $pengumpulan)
    {
        $tugas = $pengumpulan->tugas;
        $this->milikGuru($tugas);
        $rubrik = $tugas->rubrikTugas;

        $rules = ['umpan_balik' => ['nullable', 'string', 'max:2000']];
        if ($rubrik->isEmpty()) {
            $rules['nilai'] = ['required', 'integer', 'min:0', 'max:100'];
        } else {
            foreach ($rubrik as $r) {
                $rules["skor.{$r->id}"] = ['required', 'integer', 'min:0', "max:{$r->bobot}"];
            }
        }
        $data = $request->validate($rules);

        DB::transaction(function () use ($data, $rubrik, $pengumpulan) {
            $total = 0;
            foreach ($rubrik as $r) {
                $skor = (int) $data['skor'][$r->id];
                $total += $skor;
                $pengumpulan->penilaianRubrik()->updateOrCreate(['rubrik_tugas_id' => $r->id], ['skor' => $skor]);
            }

            $pengumpulan->update([
                'nilai'       => $rubrik->isEmpty() ? $data['nilai'] : (int) round($total / $rubrik->sum('bobot') * 100),
                'umpan_balik' => $data['umpan_balik'] ?? null,
                'status'      => 'dinilai',
            ]);
        });

        return back()->with('success', 'Nilai disimpan.');
    }

    public function berkas(PengumpulanTugas $pengumpulan)
    {
        $this->milikGuru($pengumpulan->tugas);
        abort_unless($pengumpulan->berkas && Storage::disk('local')->exists($pengumpulan->berkas), 404);

        return Storage::disk('local')->download($pengumpulan->berkas);
    }
}
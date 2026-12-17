<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use App\Models\PengampuKelas;
use App\Models\SoalUjian;
use App\Models\Ujian;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class UjianController extends Controller
{
    private function guru(): Guru
    {
        $guru = auth()->user()->guru;
        abort_if(! $guru, 403, 'Akun ini belum terhubung ke data guru.');
        return $guru;
    }

    public function index()
    {
        $guru = $this->guru();

        $pengampu = PengampuKelas::with(['kelas', 'mataPelajaran'])
            ->where('guru_id', $guru->id)
            ->get();

        $mapelIds = $pengampu->pluck('mata_pelajaran_id')->unique()->values();
        $mapels = $pengampu->pluck('mataPelajaran')->unique('id')->values();

        $soal = SoalUjian::with('mataPelajaran')
            ->whereIn('mata_pelajaran_id', $mapelIds)
            ->latest()
            ->get();

        $ujians = Ujian::with(['pengampuKelas.kelas', 'pengampuKelas.mataPelajaran'])
            ->withCount('soalUjians')
            ->whereIn('pengampu_kelas_id', $pengampu->pluck('id'))
            ->latest()
            ->get();

        return view('guru.ujian', compact('pengampu', 'mapels', 'soal', 'ujians'));
    }

    public function storeSoal(Request $request)
    {
        $guru = $this->guru();
        $mapelIds = PengampuKelas::where('guru_id', $guru->id)->pluck('mata_pelajaran_id')->unique()->all();

        $data = $request->validate([
            'mata_pelajaran_id' => ['required', Rule::in($mapelIds)],
            'pertanyaan'        => ['required', 'string', 'max:5000'],
            'jenis'             => ['required', 'in:pilihan_ganda,isian,esai'],
            'kesulitan'         => ['required', 'in:mudah,sedang,sulit'],
            'kompetensi_dasar'  => ['nullable', 'string', 'max:150'],
            'bobot'             => ['nullable', 'integer', 'min:1', 'max:100'],
            'pilihan'           => ['nullable', 'array'],
            'pilihan.*'         => ['nullable', 'string', 'max:500'],
            'kunci'             => ['nullable', 'string', 'max:500'],
        ], [
            'mata_pelajaran_id.required' => 'Pilih mata pelajaran.',
            'pertanyaan.required'        => 'Teks soal wajib diisi.',
        ]);

        $pilihan = null;
        if ($data['jenis'] === 'pilihan_ganda') {
            $pilihan = collect($data['pilihan'] ?? [])->map(fn ($v) => trim((string) $v))->filter()->values()->all();
            if (count($pilihan) < 2) {
                return back()->withInput()->withErrors(['pilihan' => 'Soal pilihan ganda minimal memiliki 2 pilihan jawaban.']);
            }
        }

        SoalUjian::create([
            'mata_pelajaran_id' => $data['mata_pelajaran_id'],
            'pertanyaan'        => $data['pertanyaan'],
            'jenis'             => $data['jenis'],
            'pilihan'           => $pilihan,
            'kunci'             => $data['kunci'] ?? null,
            'bobot'             => $data['bobot'] ?? 10,
            'kesulitan'         => $data['kesulitan'],
            'kompetensi_dasar'  => $data['kompetensi_dasar'] ?? null,
        ]);

        return back()->with('success', 'Soal berhasil ditambahkan ke bank soal.');
    }

    public function destroySoal(SoalUjian $soal)
    {
        $guru = $this->guru();
        $mapelIds = PengampuKelas::where('guru_id', $guru->id)->pluck('mata_pelajaran_id')->all();
        abort_unless(in_array($soal->mata_pelajaran_id, $mapelIds), 403);

        $soal->delete();
        return back()->with('success', 'Soal dihapus dari bank soal.');
    }

    public function storeUjian(Request $request)
    {
        $guru = $this->guru();

        $data = $request->validate([
            'nama'              => ['required', 'string', 'max:150'],
            'pengampu_kelas_id' => ['required', Rule::exists('pengampu_kelas', 'id')->where('guru_id', $guru->id)],
            'jenis'             => ['nullable', 'in:kuis,pts,pas'],
            'durasi_menit'      => ['required', 'integer', 'min:1', 'max:360'],
            'mulai_pada'        => ['required', 'date'],
            'selesai_pada'      => ['nullable', 'date', 'after:mulai_pada'],
            'soal_ids'          => ['nullable', 'array'],
            'soal_ids.*'        => ['integer', 'exists:soal_ujians,id'],
        ], [
            'nama.required'              => 'Nama ujian wajib diisi.',
            'pengampu_kelas_id.required' => 'Kelas ajar wajib dipilih.',
            'durasi_menit.required'      => 'Durasi wajib diisi.',
            'mulai_pada.required'        => 'Jadwal mulai wajib diisi.',
        ]);

        $mulai = Carbon::parse($data['mulai_pada']);
        $selesai = ! empty($data['selesai_pada'])
            ? Carbon::parse($data['selesai_pada'])
            : $mulai->copy()->addMinutes((int) $data['durasi_menit'])->addHours(2);

        $pengampu = PengampuKelas::findOrFail($data['pengampu_kelas_id']);

        $ujian = DB::transaction(function () use ($request, $data, $mulai, $selesai, $pengampu) {
            $ujian = Ujian::create([
                'pengampu_kelas_id'  => $data['pengampu_kelas_id'],
                'nama'               => $data['nama'],
                'jenis'              => $data['jenis'] ?? 'kuis',
                'mulai_pada'         => $mulai,
                'selesai_pada'       => $selesai,
                'durasi_menit'       => $data['durasi_menit'],
                'acak_soal'          => $request->boolean('acak_soal'),
                'acak_jawaban'       => $request->boolean('acak_jawaban'),
                'wajib_fullscreen'   => $request->boolean('wajib_fullscreen'),
                'deteksi_pindah_tab' => $request->boolean('deteksi_pindah_tab'),
                'blokir_salin'       => $request->boolean('blokir_salin'),
                'kunci_otomatis'     => $request->boolean('kunci_otomatis'),
                'status'             => 'terbit',
            ]);

            $soalIds = $data['soal_ids'] ?? [];
            if (empty($soalIds)) {
                $soalIds = SoalUjian::where('mata_pelajaran_id', $pengampu->mata_pelajaran_id)
                    ->whereNull('ujian_id')
                    ->pluck('id')
                    ->all();
            }

            if (! empty($soalIds)) {
                $soals = SoalUjian::whereIn('id', $soalIds)
                    ->where('mata_pelajaran_id', $pengampu->mata_pelajaran_id)
                    ->get();

                foreach ($soals as $s) {
                    if ($s->ujian_id === null) {
                        $s->update(['ujian_id' => $ujian->id]);
                    } else {
                        // Duplikat dari soal ujian lain agar tidak memutus soal ujian lama
                        $clone = $s->replicate();
                        $clone->ujian_id = $ujian->id;
                        $clone->save();
                    }
                }
            }

            return $ujian;
        });

        return back()->with('success', "Ujian \"{$ujian->nama}\" berhasil diterbitkan.");
    }
}

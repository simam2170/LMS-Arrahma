<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\PengumpulanTugas;
use App\Models\Siswa;
use App\Models\Tugas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TugasController extends Controller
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

        $tugas = Tugas::with(['pengampuKelas.mataPelajaran', 'rubrikTugas'])
            ->whereHas('pengampuKelas', fn ($q) => $q->where('kelas_id', $siswa->kelas_id))
            ->orderByDesc('tenggat')->get();

        $kiriman = PengumpulanTugas::where('siswa_id', $siswa->id)
            ->orderBy('versi')->get()->keyBy('tugas_id');

        return view('siswa.tugas', compact('tugas', 'kiriman'));
    }

    public function kumpul(Request $request, Tugas $tugas)
    {
        $siswa = $this->siswa();
        abort_unless($tugas->pengampuKelas->kelas_id === $siswa->kelas_id, 404);

        $lama = PengumpulanTugas::where('tugas_id', $tugas->id)->where('siswa_id', $siswa->id)
            ->orderByDesc('versi')->first();

        if ($lama && $lama->status === 'dinilai') {
            return back()->withErrors(['tugas' => 'Tugas sudah dinilai, tidak bisa dikirim ulang.']);
        }

        $data = $request->validate([
            'berkas'  => ['nullable', 'required_without_all:tautan,kode', 'file', 'mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,jpg,jpeg,png,zip', 'max:20480'],
            'tautan'  => ['nullable', 'url:http,https', 'max:500'],
            'kode'    => ['nullable', 'string', 'max:50000'],
            'catatan' => ['nullable', 'string', 'max:2000'],
        ], [
            'berkas.required_without_all' => 'Isi minimal salah satu: berkas, tautan, atau kode.',
            'berkas.max'                  => 'Ukuran berkas maksimal 20 MB.',
        ]);

        $file = $request->file('berkas');

        PengumpulanTugas::create([
            'tugas_id'         => $tugas->id,
            'siswa_id'         => $siswa->id,
            'versi'            => ($lama->versi ?? 0) + 1,
            'jenis_berkas'     => $file ? strtolower($file->getClientOriginalExtension()) : (! empty($data['tautan']) ? 'tautan' : 'kode'),
            'berkas'           => $file?->store('tugas', 'local'),
            'tautan'           => $data['tautan'] ?? null,
            'kode'             => $data['kode'] ?? null,
            'catatan'          => $data['catatan'] ?? null,
            'dikumpulkan_pada' => now(),
            'status'           => 'menunggu',
        ]);

        return back()->with('success', "Tugas \"{$tugas->judul}\" terkirim.");
    }

    public function berkas(PengumpulanTugas $pengumpulan)
    {
        abort_unless($pengumpulan->siswa_id === $this->siswa()->id, 404);
        abort_unless($pengumpulan->berkas && Storage::disk('local')->exists($pengumpulan->berkas), 404);

        return Storage::disk('local')->download($pengumpulan->berkas);
    }
}
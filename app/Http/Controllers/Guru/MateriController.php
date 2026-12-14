<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use App\Models\Materi;
use App\Models\PengampuKelas;
use App\Models\TujuanPembelajaran;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class MateriController extends Controller
{
    private function guru(): Guru
    {
        $guru = auth()->user()->guru;
        abort_if(! $guru, 403, 'Akun ini belum terhubung ke data guru.');
        return $guru;
    }

    /** Pastikan materi milik kelas ajar guru yang sedang login. */
    private function milikGuru(Materi $materi): void
    {
        abort_unless($materi->pengampuKelas && $materi->pengampuKelas->guru_id === $this->guru()->id, 403);
    }

    public function index()
    {
        $guru = $this->guru();

        $pengampu = PengampuKelas::with(['mataPelajaran', 'kelas'])
            ->where('guru_id', $guru->id)->get()
            ->sortBy(fn ($p) => $p->mataPelajaran->nama . '|' . $p->kelas->nama)->values();

        // TP dikelompokkan per mata pelajaran, dipakai untuk mengisi dropdown TP lewat JS
        $tpPerMapel = TujuanPembelajaran::whereIn('mata_pelajaran_id', $pengampu->pluck('mata_pelajaran_id')->unique())
            ->orderBy('tingkat')->orderBy('urutan_atp')->get()
            ->groupBy('mata_pelajaran_id')
            ->map(fn ($g) => $g->map(fn ($t) => [
                'id'    => $t->id,
                'label' => $t->kode . ' – ' . \Illuminate\Support\Str::limit($t->deskripsi, 55),
            ])->values());

        $materi = Materi::with(['pengampuKelas.mataPelajaran', 'pengampuKelas.kelas', 'tujuanPembelajaran'])
            ->whereIn('pengampu_kelas_id', $pengampu->pluck('id'))
            ->latest()->get();

        return view('guru.materi', compact('pengampu', 'tpPerMapel', 'materi'));
    }

    public function store(Request $request)
    {
        $guru  = $this->guru();
        $jenis = $request->input('jenis');

        $rules = [
            'pengampu_kelas_id'      => ['required', Rule::exists('pengampu_kelas', 'id')->where('guru_id', $guru->id)],
            'tujuan_pembelajaran_id' => ['nullable', 'exists:tujuan_pembelajarans,id'],
            'judul'                  => ['required', 'string', 'max:150'],
            'bab'                    => ['required', 'string', 'max:100'],
            'jenis'                  => ['required', 'in:pdf,video,slide,tautan'],
            'rilis_pada'             => ['nullable', 'date'],
            'status'                 => ['required', 'in:draf,terbit'],
            'tautan'                 => $jenis === 'tautan' ? ['required', 'url', 'max:500'] : ['nullable', 'url', 'max:500'],
            'berkas'                 => match ($jenis) {
                'pdf'   => ['required', 'file', 'mimes:pdf', 'max:51200'],
                'slide' => ['required', 'file', 'mimes:pdf,ppt,pptx', 'max:51200'],
                'video' => ['nullable', 'required_without:tautan', 'file', 'mimes:mp4,webm,mov', 'max:51200'],
                default => ['nullable'],
            },
        ];

        $data = $request->validate($rules, [
            'pengampu_kelas_id.required'         => 'Pilih kelas dan mata pelajaran.',
            'pengampu_kelas_id.exists'           => 'Kelas tersebut bukan kelas ajar kamu.',
            'judul.required'                     => 'Judul wajib diisi.',
            'bab.required'                       => 'Bab wajib diisi.',
            'berkas.required'                    => 'Pilih berkas yang akan diunggah.',
            'berkas.required_without'            => 'Unggah berkas video atau isi tautan video.',
            'berkas.mimes'                       => 'Format berkas tidak sesuai dengan jenis materi.',
            'berkas.max'                         => 'Ukuran berkas maksimal 50 MB.',
            'berkas.uploaded'                    => 'Berkas gagal diunggah. Ukuran melebihi batas upload server (cek upload_max_filesize di php.ini).',
            'tautan.required'                    => 'Tautan wajib diisi.',
            'tautan.url'                         => 'Tautan harus diawali https://',
        ]);

        // TP harus milik mata pelajaran yang sama dengan kelas ajar yang dipilih
        if (! empty($data['tujuan_pembelajaran_id'])) {
            $mapelId = PengampuKelas::find($data['pengampu_kelas_id'])->mata_pelajaran_id;
            $cocok   = TujuanPembelajaran::where('id', $data['tujuan_pembelajaran_id'])->where('mata_pelajaran_id', $mapelId)->exists();
            abort_unless($cocok, 422, 'TP tidak sesuai dengan mata pelajaran.');
        }

        // Status: terbit + waktu rilis di masa depan = terjadwal
        $rilis = ! empty($data['rilis_pada']) ? Carbon::parse($data['rilis_pada']) : null;
        if ($data['status'] === 'terbit') {
            if ($rilis && $rilis->isFuture()) {
                $status = 'terjadwal';
            } else {
                $status = 'terbit';
                $rilis  = $rilis ?? now();
            }
        } else {
            $status = 'draf';
        }

        $berkas = null;
        if ($jenis !== 'tautan' && $request->hasFile('berkas')) {
            $berkas = $request->file('berkas')->store('materi', 'local');
        }

        $materi = Materi::create([
            'pengampu_kelas_id'      => $data['pengampu_kelas_id'],
            'tujuan_pembelajaran_id' => $data['tujuan_pembelajaran_id'] ?? null,
            'judul'                  => $data['judul'],
            'bab'                    => $data['bab'],
            'jenis'                  => $jenis,
            'berkas'                 => $berkas,
            'tautan'                 => $data['tautan'] ?? null,
            'rilis_pada'             => $rilis,
            'status'                 => $status,
        ]);

        $label = $materi->statusInfo()[0];
        return redirect()->route('guru.materi')->with('success', "Materi \"{$materi->judul}\" tersimpan ({$label}).");
    }

    public function ubahStatus(Request $request, Materi $materi)
    {
        $this->milikGuru($materi);
        $target = $request->validate(['status' => 'required|in:draf,terbit'])['status'];

        if ($target === 'draf') {
            $materi->update(['status' => 'draf']);
        } elseif ($materi->rilis_pada && $materi->rilis_pada->isFuture()) {
            $materi->update(['status' => 'terjadwal']);
        } else {
            $materi->update(['status' => 'terbit', 'rilis_pada' => $materi->rilis_pada ?? now()]);
        }

        return back()->with('success', "Status materi \"{$materi->judul}\": {$materi->fresh()->statusInfo()[0]}.");
    }

    public function destroy(Materi $materi)
    {
        $this->milikGuru($materi);

        if ($materi->berkas) {
            Storage::disk('local')->delete($materi->berkas);
        }
        $judul = $materi->judul;
        $materi->delete();

        return back()->with('success', "Materi \"{$judul}\" dihapus.");
    }

    public function berkas(Materi $materi)
    {
        $this->milikGuru($materi);
        return $materi->responBerkas();
    }
}
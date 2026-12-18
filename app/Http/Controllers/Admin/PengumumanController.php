<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengumuman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PengumumanController extends Controller
{
    public function index()
    {
        $daftar = Pengumuman::with('penulis')->latest()->get();
        return view('admin.pengumuman.index', compact('daftar'));
    }

    public function create()
    {
        return view('admin.pengumuman.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'judul'    => ['required', 'string', 'max:200'],
            'kategori' => ['required', 'in:Umum,Akademik,Ujian,Kegiatan'],
            'gambar'   => ['nullable', 'required_without:isi', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'isi'      => ['nullable', 'string'],
            'status'   => ['required', 'in:Draft,Terbit'],
        ], [
            'judul.required'           => 'Judul pengumuman wajib diisi.',
            'gambar.required_without'  => 'Unggah poster/gambar atau isi keterangan pengumuman.',
            'gambar.image'             => 'File harus berupa gambar.',
            'gambar.mimes'             => 'Format poster harus JPG, PNG, atau WEBP.',
            'gambar.max'               => 'Ukuran poster maksimal 5 MB.',
        ]);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('pengumuman', 'public');
        }

        $data['dibuat_oleh']    = auth()->id();
        $data['tanggal_terbit'] = $data['status'] === 'Terbit' ? now() : null;

        Pengumuman::create($data);

        return redirect()->route('admin.pengumuman.index')->with('success', 'Pengumuman berhasil ditambahkan.');
    }

    public function edit(Pengumuman $pengumuman)
    {
        return view('admin.pengumuman.edit', compact('pengumuman'));
    }

    public function update(Request $request, Pengumuman $pengumuman)
    {
        $data = $request->validate([
            'judul'        => ['required', 'string', 'max:200'],
            'kategori'     => ['required', 'in:Umum,Akademik,Ujian,Kegiatan'],
            'gambar'       => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'isi'          => ['nullable', 'string'],
            'status'       => ['required', 'in:Draft,Terbit'],
            'hapus_gambar' => ['nullable', 'boolean'],
        ], [
            'judul.required' => 'Judul pengumuman wajib diisi.',
            'gambar.image'   => 'File harus berupa gambar.',
            'gambar.mimes'   => 'Format poster harus JPG, PNG, atau WEBP.',
            'gambar.max'     => 'Ukuran poster maksimal 5 MB.',
        ]);

        $gambarPath = $pengumuman->gambar;
        if ($request->boolean('hapus_gambar') && $gambarPath) {
            Storage::disk('public')->delete($gambarPath);
            $gambarPath = null;
        }
        if ($request->hasFile('gambar')) {
            if ($gambarPath) {
                Storage::disk('public')->delete($gambarPath);
            }
            $gambarPath = $request->file('gambar')->store('pengumuman', 'public');
        }

        if (empty($gambarPath) && empty(trim((string) ($data['isi'] ?? '')))) {
            return back()->withInput()->withErrors(['gambar' => 'Unggah poster/gambar atau isi keterangan pengumuman.']);
        }

        $data['gambar'] = $gambarPath;
        $data['tanggal_terbit'] = $data['status'] === 'Terbit'
            ? ($pengumuman->tanggal_terbit ?? now())
            : null;

        $pengumuman->update($data);

        return redirect()->route('admin.pengumuman.index')->with('success', 'Pengumuman berhasil diperbarui.');
    }

    public function destroy(Pengumuman $pengumuman)
    {
        if ($pengumuman->gambar) {
            Storage::disk('public')->delete($pengumuman->gambar);
        }
        $pengumuman->delete();
        return redirect()->route('admin.pengumuman.index')->with('success', 'Pengumuman berhasil dihapus.');
    }

    public function terbit(Pengumuman $pengumuman)
    {
        $baru = $pengumuman->status === 'Terbit' ? 'Draft' : 'Terbit';
        $pengumuman->update([
            'status'         => $baru,
            'tanggal_terbit' => $baru === 'Terbit' ? now() : null,
        ]);

        return back()->with('success', "Pengumuman diubah menjadi {$baru}.");
    }
}

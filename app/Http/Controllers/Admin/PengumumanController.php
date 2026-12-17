<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengumuman;
use Illuminate\Http\Request;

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
            'isi'      => ['required', 'string'],
            'status'   => ['required', 'in:Draft,Terbit'],
        ], [
            'judul.required' => 'Judul pengumuman wajib diisi.',
            'isi.required'   => 'Isi pengumuman wajib diisi.',
        ]);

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
            'judul'    => ['required', 'string', 'max:200'],
            'kategori' => ['required', 'in:Umum,Akademik,Ujian,Kegiatan'],
            'isi'      => ['required', 'string'],
            'status'   => ['required', 'in:Draft,Terbit'],
        ]);

        $data['tanggal_terbit'] = $data['status'] === 'Terbit'
            ? ($pengumuman->tanggal_terbit ?? now())
            : null;

        $pengumuman->update($data);

        return redirect()->route('admin.pengumuman.index')->with('success', 'Pengumuman berhasil diperbarui.');
    }

    public function destroy(Pengumuman $pengumuman)
    {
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

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MataPelajaran;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MapelController extends Controller
{
    public function index()
    {
        $daftar = MataPelajaran::orderBy('kode')->get();
        return view('admin.mapel.index', compact('daftar'));
    }

    public function create()
    {
        return view('admin.mapel.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kode'     => ['required', 'string', 'max:20', 'unique:mata_pelajarans,kode'],
            'nama'     => ['required', 'string', 'max:100'],
            'kelompok' => ['required', 'in:Wajib,Peminatan'],
            'fase'     => ['nullable', 'in:E,F'],
        ], [
            'kode.required'     => 'Kode mata pelajaran wajib diisi.',
            'kode.unique'       => 'Kode mata pelajaran sudah digunakan.',
            'nama.required'     => 'Nama mata pelajaran wajib diisi.',
            'kelompok.required' => 'Kelompok wajib dipilih.',
        ]);

        $data['kode'] = strtoupper($data['kode']);
        MataPelajaran::create($data);

        return redirect()->route('admin.mapel.index')->with('success', 'Mata pelajaran berhasil ditambahkan.');
    }

    public function edit(MataPelajaran $mapel)
    {
        return view('admin.mapel.edit', compact('mapel'));
    }

    public function update(Request $request, MataPelajaran $mapel)
    {
        $data = $request->validate([
            'kode'     => ['required', 'string', 'max:20', Rule::unique('mata_pelajarans', 'kode')->ignore($mapel->id)],
            'nama'     => ['required', 'string', 'max:100'],
            'kelompok' => ['required', 'in:Wajib,Peminatan'],
            'fase'     => ['nullable', 'in:E,F'],
        ]);

        $data['kode'] = strtoupper($data['kode']);
        $mapel->update($data);

        return redirect()->route('admin.mapel.index')->with('success', 'Mata pelajaran berhasil diperbarui.');
    }

    public function destroy(MataPelajaran $mapel)
    {
        if ($mapel->pengampuKelas()->exists()) {
            return back()->with('error', 'Mata pelajaran tidak dapat dihapus karena masih digunakan pada plotting guru.');
        }

        $mapel->delete();
        return redirect()->route('admin.mapel.index')->with('success', 'Mata pelajaran berhasil dihapus.');
    }
}

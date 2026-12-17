<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TahunAjaranController extends Controller
{
    public function index()
    {
        $daftar = TahunAjaran::orderByDesc('aktif')->orderByDesc('tanggal_mulai')->get();
        return view('admin.tahun-ajaran.index', compact('daftar'));
    }

    public function create()
    {
        return view('admin.tahun-ajaran.create');
    }

    public function store(Request $request)
    {
        $data = $this->validateInput($request);

        DB::transaction(function () use ($data) {
            if ($data['aktif']) {
                TahunAjaran::where('aktif', true)->update(['aktif' => false]);
            }
            TahunAjaran::create($data);
        });

        return redirect()->route('admin.tahun-ajaran.index')->with('success', 'Tahun ajaran berhasil ditambahkan.');
    }

    public function edit(TahunAjaran $tahunAjaran)
    {
        return view('admin.tahun-ajaran.edit', compact('tahunAjaran'));
    }

    public function update(Request $request, TahunAjaran $tahunAjaran)
    {
        $data = $this->validateInput($request);

        DB::transaction(function () use ($data, $tahunAjaran) {
            if ($data['aktif']) {
                TahunAjaran::where('id', '!=', $tahunAjaran->id)->update(['aktif' => false]);
            }
            $tahunAjaran->update($data);
        });

        return redirect()->route('admin.tahun-ajaran.index')->with('success', 'Tahun ajaran berhasil diperbarui.');
    }

    public function destroy(TahunAjaran $tahunAjaran)
    {
        if ($tahunAjaran->kelas()->exists() || $tahunAjaran->paketUjians()->exists() || $tahunAjaran->nilaiSemesters()->exists()) {
            return back()->with('error', 'Tahun ajaran tidak bisa dihapus karena masih digunakan data lain.');
        }

        $tahunAjaran->delete();
        return redirect()->route('admin.tahun-ajaran.index')->with('success', 'Tahun ajaran berhasil dihapus.');
    }

    public function aktifkan(TahunAjaran $tahunAjaran)
    {
        DB::transaction(function () use ($tahunAjaran) {
            TahunAjaran::where('aktif', true)->update(['aktif' => false]);
            $tahunAjaran->update(['aktif' => true]);
        });

        return back()->with('success', "Semester {$tahunAjaran->nama} - {$tahunAjaran->semester} diaktifkan.");
    }

    private function validateInput(Request $request): array
    {
        $data = $request->validate([
            'nama'            => ['required', 'string', 'max:20'],
            'semester'        => ['required', 'in:Ganjil,Genap'],
            'tanggal_mulai'   => ['required', 'date'],
            'tanggal_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
        ], [
            'nama.required'                  => 'Tahun ajaran wajib diisi.',
            'semester.required'              => 'Semester wajib dipilih.',
            'tanggal_mulai.required'         => 'Tanggal mulai wajib diisi.',
            'tanggal_selesai.required'       => 'Tanggal selesai wajib diisi.',
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai harus setelah atau sama dengan tanggal mulai.',
        ]);

        $data['aktif'] = $request->boolean('aktif');
        return $data;
    }
}

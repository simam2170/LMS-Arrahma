<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class SiswaController extends Controller
{
    public function index()
    {
        $daftar = Siswa::with(['user', 'kelas'])->orderBy('nama')->get();
        return view('admin.siswa.index', compact('daftar'));
    }

    public function create()
    {
        $daftarRombel = Kelas::with('tahunAjaran')->orderBy('tingkat')->orderBy('nama')->get();
        return view('admin.siswa.create', compact('daftarRombel'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'          => ['required', 'string', 'max:255'],
            'email'         => ['required', 'email', 'max:255', 'unique:users,email'],
            'password'      => ['required', 'string', 'min:8'],
            'nis'           => ['nullable', 'string', 'max:50', 'unique:siswas,nis'],
            'nisn'          => ['nullable', 'string', 'max:50', 'unique:siswas,nisn'],
            'jenis_kelamin' => ['nullable', 'in:L,P'],
            'tempat_lahir'  => ['nullable', 'string', 'max:100'],
            'tanggal_lahir' => ['nullable', 'date'],
            'no_hp'         => ['nullable', 'string', 'max:30'],
            'alamat'        => ['nullable', 'string', 'max:1000'],
            'rombel_id'     => ['nullable', 'exists:kelas,id'],
        ], [
            'name.required'     => 'Nama lengkap wajib diisi.',
            'email.required'    => 'Email wajib diisi.',
            'email.unique'      => 'Email sudah terdaftar.',
            'password.required' => 'Password wajib diisi.',
            'password.min'      => 'Password minimal 8 karakter.',
            'nis.unique'        => 'NIS sudah terdaftar.',
            'nisn.unique'       => 'NISN sudah terdaftar.',
        ]);

        DB::transaction(function () use ($data) {
            $username = ($data['nisn'] ?? null) ?: (($data['nis'] ?? null) ?: $data['email']);
            if (User::where('username', $username)->exists()) {
                $username = $data['email'];
            }

            $user = User::create([
                'name'     => $data['name'],
                'username' => $username,
                'email'    => $data['email'],
                'password' => Hash::make($data['password']),
                'role'     => 'siswa',
            ]);

            Siswa::create([
                'user_id'       => $user->id,
                'kelas_id'      => ($data['rombel_id'] ?? null) ?: null,
                'nis'           => ($data['nis'] ?? null) ?: null,
                'nisn'          => ($data['nisn'] ?? null) ?: null,
                'nama'          => $data['name'],
                'jenis_kelamin' => ($data['jenis_kelamin'] ?? null) ?: null,
                'tempat_lahir'  => ($data['tempat_lahir'] ?? null) ?: null,
                'tanggal_lahir' => ($data['tanggal_lahir'] ?? null) ?: null,
                'no_hp'         => ($data['no_hp'] ?? null) ?: null,
                'alamat'        => ($data['alamat'] ?? null) ?: null,
            ]);
        });

        return redirect()->route('admin.siswa.index')->with('success', 'Data siswa dan akun login berhasil ditambahkan.');
    }

    public function edit(Siswa $siswa)
    {
        $siswa->load('user');
        $daftarRombel = Kelas::with('tahunAjaran')->orderBy('tingkat')->orderBy('nama')->get();

        return view('admin.siswa.edit', compact('siswa', 'daftarRombel'));
    }

    public function update(Request $request, Siswa $siswa)
    {
        $data = $request->validate([
            'name'          => ['required', 'string', 'max:255'],
            'email'         => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($siswa->user_id)],
            'password'      => ['nullable', 'string', 'min:8'],
            'nis'           => ['nullable', 'string', 'max:50', Rule::unique('siswas', 'nis')->ignore($siswa->id)],
            'nisn'          => ['nullable', 'string', 'max:50', Rule::unique('siswas', 'nisn')->ignore($siswa->id)],
            'jenis_kelamin' => ['nullable', 'in:L,P'],
            'tempat_lahir'  => ['nullable', 'string', 'max:100'],
            'tanggal_lahir' => ['nullable', 'date'],
            'no_hp'         => ['nullable', 'string', 'max:30'],
            'alamat'        => ['nullable', 'string', 'max:1000'],
            'rombel_id'     => ['nullable', 'exists:kelas,id'],
        ]);

        DB::transaction(function () use ($data, $siswa) {
            if ($siswa->user) {
                $username = ($data['nisn'] ?? null) ?: (($data['nis'] ?? null) ?: $data['email']);
                $userPayload = [
                    'name'     => $data['name'],
                    'email'    => $data['email'],
                    'username' => $username,
                ];
                if (! empty($data['password'])) {
                    $userPayload['password'] = Hash::make($data['password']);
                }
                $siswa->user->update($userPayload);
            }

            $siswa->update([
                'kelas_id'      => ($data['rombel_id'] ?? null) ?: null,
                'nis'           => ($data['nis'] ?? null) ?: null,
                'nisn'          => ($data['nisn'] ?? null) ?: null,
                'nama'          => $data['name'],
                'jenis_kelamin' => ($data['jenis_kelamin'] ?? null) ?: null,
                'tempat_lahir'  => ($data['tempat_lahir'] ?? null) ?: null,
                'tanggal_lahir' => ($data['tanggal_lahir'] ?? null) ?: null,
                'no_hp'         => ($data['no_hp'] ?? null) ?: null,
                'alamat'        => ($data['alamat'] ?? null) ?: null,
            ]);
        });

        return redirect()->route('admin.siswa.index')->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroy(Siswa $siswa)
    {
        DB::transaction(function () use ($siswa) {
            $user = $siswa->user;
            $siswa->delete();
            $user?->delete();
        });

        return redirect()->route('admin.siswa.index')->with('success', 'Data siswa berhasil dihapus.');
    }
}

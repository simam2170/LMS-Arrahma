<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class GuruController extends Controller
{
    public function index()
    {
        $daftar = Guru::with('user')->orderBy('nama')->get();
        return view('admin.guru.index', compact('daftar'));
    }

    public function create()
    {
        return view('admin.guru.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'          => ['required', 'string', 'max:255'],
            'email'         => ['required', 'email', 'max:255', 'unique:users,email'],
            'password'      => ['required', 'string', 'min:8'],
            'nip'           => ['nullable', 'string', 'max:50', 'unique:gurus,nip'],
            'jenis_kelamin' => ['nullable', 'in:L,P'],
            'no_hp'         => ['nullable', 'string', 'max:30'],
            'alamat'        => ['nullable', 'string', 'max:1000'],
        ], [
            'name.required'     => 'Nama lengkap wajib diisi.',
            'email.required'    => 'Email wajib diisi.',
            'email.unique'      => 'Email sudah terdaftar.',
            'password.required' => 'Password wajib diisi.',
            'password.min'      => 'Password minimal 8 karakter.',
            'nip.unique'        => 'NIP sudah terdaftar.',
        ]);

        DB::transaction(function () use ($data) {
            $username = ! empty($data['nip']) ? $data['nip'] : $data['email'];
            if (User::where('username', $username)->exists()) {
                $username = $data['email'];
            }

            $user = User::create([
                'name'     => $data['name'],
                'username' => $username,
                'email'    => $data['email'],
                'password' => Hash::make($data['password']),
                'role'     => 'guru',
            ]);

            Guru::create([
                'user_id'       => $user->id,
                'nip'           => ($data['nip'] ?? null) ?: null,
                'nama'          => $data['name'],
                'jenis_kelamin' => ($data['jenis_kelamin'] ?? null) ?: null,
                'telepon'       => ($data['no_hp'] ?? null) ?: null,
                'no_hp'         => ($data['no_hp'] ?? null) ?: null,
                'alamat'        => ($data['alamat'] ?? null) ?: null,
            ]);
        });

        return redirect()->route('admin.guru.index')->with('success', 'Data guru dan akun login berhasil ditambahkan.');
    }

    public function edit(Guru $guru)
    {
        $guru->load('user');
        return view('admin.guru.edit', compact('guru'));
    }

    public function update(Request $request, Guru $guru)
    {
        $data = $request->validate([
            'name'          => ['required', 'string', 'max:255'],
            'email'         => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($guru->user_id)],
            'password'      => ['nullable', 'string', 'min:8'],
            'nip'           => ['nullable', 'string', 'max:50', Rule::unique('gurus', 'nip')->ignore($guru->id)],
            'jenis_kelamin' => ['nullable', 'in:L,P'],
            'no_hp'         => ['nullable', 'string', 'max:30'],
            'alamat'        => ['nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($data, $guru) {
            if ($guru->user) {
                $userPayload = [
                    'name'     => $data['name'],
                    'email'    => $data['email'],
                    'username' => ($data['nip'] ?? null) ?: $data['email'],
                ];
                if (! empty($data['password'])) {
                    $userPayload['password'] = Hash::make($data['password']);
                }
                $guru->user->update($userPayload);
            }

            $guru->update([
                'nip'           => ($data['nip'] ?? null) ?: null,
                'nama'          => $data['name'],
                'jenis_kelamin' => ($data['jenis_kelamin'] ?? null) ?: null,
                'telepon'       => ($data['no_hp'] ?? null) ?: null,
                'no_hp'         => ($data['no_hp'] ?? null) ?: null,
                'alamat'        => ($data['alamat'] ?? null) ?: null,
            ]);
        });

        return redirect()->route('admin.guru.index')->with('success', 'Data guru berhasil diperbarui.');
    }

    public function destroy(Guru $guru)
    {
        DB::transaction(function () use ($guru) {
            $user = $guru->user;
            $guru->delete();
            $user?->delete();
        });

        return redirect()->route('admin.guru.index')->with('success', 'Data guru berhasil dihapus.');
    }
}

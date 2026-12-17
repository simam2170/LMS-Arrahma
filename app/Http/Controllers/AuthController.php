<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $cred = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ], [
            'username.required' => 'NISN / NIP / Email wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $field = filter_var($cred['username'], FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
        $user = User::where($field, $cred['username'])->first();

        if ($user && Hash::check($cred['password'], $user->password)) {
            $role = in_array($user->role, ['admin', 'guru', 'siswa'], true) ? $user->role : 'siswa';

            Auth::guard($role)->login($user, $request->boolean('remember'));
            $request->session()->regenerate();

            $beranda = match ($role) {
                'admin' => 'admin.dashboard',
                'guru'  => 'guru.dashboard',
                default => 'siswa.dashboard',
            };

            $intended = $request->session()->pull('url.intended');
            $prefix = '/' . $role;
            if ($intended) {
                $path = parse_url($intended, PHP_URL_PATH) ?: '';
                if ($path === $prefix || str_starts_with($path, $prefix . '/')) {
                    return redirect()->to($intended);
                }
            }

            return redirect()->route($beranda);
        }

        return back()->withErrors(['username' => 'NISN/NIP/Email atau kata sandi salah.'])->onlyInput('username');
    }

    public function logout(Request $request)
    {
        $refererPath = parse_url($request->headers->get('referer', ''), PHP_URL_PATH) ?: '';
        $targetGuard = $request->input('guard');

        if (! $targetGuard) {
            if ($refererPath === '/admin' || str_starts_with($refererPath, '/admin/')) {
                $targetGuard = 'admin';
            } elseif ($refererPath === '/guru' || str_starts_with($refererPath, '/guru/')) {
                $targetGuard = 'guru';
            } elseif ($refererPath === '/siswa' || str_starts_with($refererPath, '/siswa/')) {
                $targetGuard = 'siswa';
            }
        }

        if ($targetGuard && in_array($targetGuard, ['admin', 'guru', 'siswa'], true)) {
            Auth::guard($targetGuard)->logout();
        } else {
            foreach (['admin', 'guru', 'siswa', 'web'] as $g) {
                Auth::guard($g)->logout();
            }
        }

        $stillLoggedIn = collect(['admin', 'guru', 'siswa'])->contains(fn ($g) => Auth::guard($g)->check());
        if (! $stillLoggedIn) {
            $request->session()->invalidate();
        }
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}

<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/', fn () => redirect()->route('login'));
Route::view('login', 'auth.login')->name('login');
Route::post('login', function (\Illuminate\Http\Request $request) {
    return redirect()->route($request->input('role') === 'guru' ? 'guru.dashboard' : 'siswa.dashboard');
})->name('login.demo');

Route::prefix('siswa')->name('siswa.')->group(function () {
    Route::view('/', 'siswa.dashboard')->name('dashboard');
    Route::view('presensi', 'siswa.presensi')->name('presensi');
    Route::view('materi', 'siswa.materi')->name('materi');
    Route::view('tugas', 'siswa.tugas')->name('tugas');
    Route::view('ujian', 'siswa.ujian')->name('ujian');
    Route::view('ujian/kerjakan', 'siswa.ujian-kerjakan')->name('ujian.kerjakan');
    Route::view('nilai', 'siswa.nilai')->name('nilai');
    Route::view('notifikasi', 'siswa.notifikasi')->name('notifikasi');
    Route::view('pembayaran', 'siswa.pembayaran')->name('pembayaran');
});

// ---- Role Guru (termasuk wali kelas) ----
Route::prefix('guru')->name('guru.')->group(function () {
    Route::view('/', 'guru.dashboard')->name('dashboard');
    Route::view('materi', 'guru.materi')->name('materi');
    Route::view('presensi', 'guru.presensi')->name('presensi');
    Route::view('tugas', 'guru.tugas')->name('tugas');
    Route::view('ujian', 'guru.ujian')->name('ujian');
    Route::view('koreksi', 'guru.koreksi')->name('koreksi');
    Route::view('nilai', 'guru.nilai')->name('nilai');
});

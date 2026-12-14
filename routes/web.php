<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Guru\MateriController as GuruMateriController;
use App\Http\Controllers\Guru\PresensiController as GuruPresensiController;
use App\Http\Controllers\Guru\TugasController as GuruTugasController;
use App\Http\Controllers\Siswa\MateriController as SiswaMateriController;
use App\Http\Controllers\Siswa\PresensiController as SiswaPresensiController;
use App\Http\Controllers\Siswa\TugasController as SiswaTugasController;
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Support\Facades\Route;

// ---- Beranda: arahkan sesuai status login dan peran ----
Route::get('/', function () {
    if (! auth()->check()) {
        return redirect()->route('login');
    }
    return redirect()->route(auth()->user()->role === 'guru' ? 'guru.dashboard' : 'siswa.dashboard');
});

// ---- Login / logout ----
Route::middleware('guest')->group(function () {
    Route::get('login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AuthController::class, 'login'])->middleware('throttle:10,1');
});
Route::post('logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ---- Role Siswa ----
Route::prefix('siswa')->name('siswa.')->middleware(['auth', RoleMiddleware::class . ':siswa'])->group(function () {
    Route::view('/', 'siswa.dashboard')->name('dashboard');
    Route::view('presensi', 'siswa.presensi')->name('presensi');
    Route::post('presensi/absen', [SiswaPresensiController::class, 'absen'])->name('presensi.absen');

    // Materi
    Route::get('materi', [SiswaMateriController::class, 'index'])->name('materi');
    Route::post('materi/{materi}/selesai', [SiswaMateriController::class, 'selesai'])->name('materi.selesai');
    Route::get('materi/{materi}/berkas', [SiswaMateriController::class, 'berkas'])->name('materi.berkas');

    // Tugas
    Route::get('tugas', [SiswaTugasController::class, 'index'])->name('tugas');
    Route::post('tugas/{tugas}/kumpul', [SiswaTugasController::class, 'kumpul'])->name('tugas.kumpul');
    Route::get('pengumpulan/{pengumpulan}/berkas', [SiswaTugasController::class, 'berkas'])->name('tugas.berkas');

    Route::view('ujian', 'siswa.ujian')->name('ujian');
    Route::view('ujian/kerjakan', 'siswa.ujian-kerjakan')->name('ujian.kerjakan');
    Route::view('nilai', 'siswa.nilai')->name('nilai');
    Route::view('pembayaran', 'siswa.pembayaran')->name('pembayaran');
    Route::view('notifikasi', 'siswa.notifikasi')->name('notifikasi');
});

// ---- Role Guru (termasuk wali kelas) ----
Route::prefix('guru')->name('guru.')->middleware(['auth', RoleMiddleware::class . ':guru'])->group(function () {
    Route::view('/', 'guru.dashboard')->name('dashboard');

    // Materi
    Route::get('materi', [GuruMateriController::class, 'index'])->name('materi');
    Route::post('materi', [GuruMateriController::class, 'store'])->name('materi.store');
    Route::patch('materi/{materi}/status', [GuruMateriController::class, 'ubahStatus'])->name('materi.status');
    Route::delete('materi/{materi}', [GuruMateriController::class, 'destroy'])->name('materi.destroy');
    Route::get('materi/{materi}/berkas', [GuruMateriController::class, 'berkas'])->name('materi.berkas');

    // Presensi (pakai controller, bukan view langsung)
    Route::get('presensi', [GuruPresensiController::class, 'index'])->name('presensi');
    Route::post('presensi/buka', [GuruPresensiController::class, 'buka'])->name('presensi.buka');
    Route::get('presensi/{sesi}/data', [GuruPresensiController::class, 'data'])->name('presensi.data');
    Route::post('presensi/{sesi}/tutup', [GuruPresensiController::class, 'tutup'])->name('presensi.tutup');
    Route::patch('presensi/{sesi}/siswa/{siswa}', [GuruPresensiController::class, 'ubah'])->name('presensi.ubah');

    // Tugas
    Route::get('tugas', [GuruTugasController::class, 'index'])->name('tugas');
    Route::post('tugas', [GuruTugasController::class, 'store'])->name('tugas.store');
    Route::put('tugas/{tugas}', [GuruTugasController::class, 'update'])->name('tugas.update');
    Route::delete('tugas/{tugas}', [GuruTugasController::class, 'destroy'])->name('tugas.destroy');
    Route::put('pengumpulan/{pengumpulan}/nilai', [GuruTugasController::class, 'nilai'])->name('tugas.nilai');
    Route::get('pengumpulan/{pengumpulan}/berkas', [GuruTugasController::class, 'berkas'])->name('tugas.berkas');

    Route::view('ujian', 'guru.ujian')->name('ujian');
    Route::view('koreksi', 'guru.koreksi')->name('koreksi');
    Route::view('nilai', 'guru.nilai')->name('nilai');
});
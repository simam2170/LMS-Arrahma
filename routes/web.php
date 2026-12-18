<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\GuruController as AdminGuruController;
use App\Http\Controllers\Admin\ImporController as AdminImporController;
use App\Http\Controllers\Admin\JadwalController as AdminJadwalController;
use App\Http\Controllers\Admin\MapelController as AdminMapelController;
use App\Http\Controllers\Admin\NilaiController as AdminNilaiController;
use App\Http\Controllers\Admin\PengumumanController as AdminPengumumanController;
use App\Http\Controllers\Admin\PlottingGuruController as AdminPlottingGuruController;
use App\Http\Controllers\Admin\RombelController as AdminRombelController;
use App\Http\Controllers\Admin\SiswaController as AdminSiswaController;
use App\Http\Controllers\Admin\SppController as AdminSppController;
use App\Http\Controllers\Admin\TahunAjaranController as AdminTahunAjaranController;
use App\Http\Controllers\Admin\UjianController as AdminUjianController;
use App\Http\Controllers\Admin\WaliKelasController as AdminWaliKelasController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MidtransWebhookController;
use App\Http\Controllers\Guru\DashboardController as GuruDashboardController;
use App\Http\Controllers\Guru\KoreksiController as GuruKoreksiController;
use App\Http\Controllers\Guru\MateriController as GuruMateriController;
use App\Http\Controllers\Guru\NilaiController as GuruNilaiController;
use App\Http\Controllers\Guru\PresensiController as GuruPresensiController;
use App\Http\Controllers\Guru\TugasController as GuruTugasController;
use App\Http\Controllers\Guru\UjianController as GuruUjianController;
use App\Http\Controllers\Siswa\DashboardController as SiswaDashboardController;
use App\Http\Controllers\Siswa\MateriController as SiswaMateriController;
use App\Http\Controllers\Siswa\NilaiController as SiswaNilaiController;
use App\Http\Controllers\Siswa\NotifikasiController as SiswaNotifikasiController;
use App\Http\Controllers\Siswa\PembayaranController as SiswaPembayaranController;
use App\Http\Controllers\Siswa\PresensiController as SiswaPresensiController;
use App\Http\Controllers\Siswa\TugasController as SiswaTugasController;
use App\Http\Controllers\Siswa\UjianController as SiswaUjianController;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Pengumuman;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

// ---- Beranda: tampilkan halaman landing terlebih dahulu ----
Route::get('/', function () {
    $tahunAktif = Schema::hasTable('tahun_ajarans')
        ? TahunAjaran::where('aktif', true)->first()
        : null;

    $labelTahunAjaran = $tahunAktif
        ? "Tahun Ajaran {$tahunAktif->nama} · Semester {$tahunAktif->semester}"
        : 'Tahun Ajaran 2026/2027 · Semester Ganjil';

    $stats = [
        'siswa'  => Siswa::count(),
        'guru'   => Guru::count(),
        'rombel' => Kelas::count(),
        'mapel'  => MataPelajaran::count(),
    ];

    $pengumumans = Pengumuman::where('status', 'Terbit')
        ->whereNull('kelas_id')
        ->latest()
        ->take(6)
        ->get();

    return view('landing', compact('labelTahunAjaran', 'stats', 'pengumumans'));
})->name('landing');

// ---- Webhook Midtrans (tanpa auth, diverifikasi signature_key SHA-512) ----
Route::post('midtrans/notification', [MidtransWebhookController::class, 'handle'])->name('midtrans.notification');

// ---- Login / logout ----
Route::get('login', [AuthController::class, 'showLogin'])->name('login');
Route::post('login', [AuthController::class, 'login'])->middleware('throttle:10,1');
Route::post('logout', [AuthController::class, 'logout'])->name('logout');

// ---- Role Siswa ----
Route::prefix('siswa')->name('siswa.')->middleware(['auth:siswa', 'role:siswa'])->group(function () {
    Route::get('/', [SiswaDashboardController::class, 'index'])->name('dashboard');

    // Presensi & Izin
    Route::get('presensi', [SiswaPresensiController::class, 'index'])->name('presensi');
    Route::post('presensi/absen', [SiswaPresensiController::class, 'absen'])->name('presensi.absen');
    Route::post('presensi/izin', [SiswaPresensiController::class, 'ajukanIzin'])->name('presensi.izin');

    // Materi
    Route::get('materi', [SiswaMateriController::class, 'index'])->name('materi');
    Route::post('materi/{materi}/selesai', [SiswaMateriController::class, 'selesai'])->name('materi.selesai');
    Route::get('materi/{materi}/berkas', [SiswaMateriController::class, 'berkas'])->name('materi.berkas');

    // Tugas
    Route::get('tugas', [SiswaTugasController::class, 'index'])->name('tugas');
    Route::post('tugas/{tugas}/kumpul', [SiswaTugasController::class, 'kumpul'])->name('tugas.kumpul');
    Route::get('pengumpulan/{pengumpulan}/berkas', [SiswaTugasController::class, 'berkas'])->name('tugas.berkas');

    // Ujian (CBT)
    Route::get('ujian', [SiswaUjianController::class, 'index'])->name('ujian');
    Route::get('ujian/{ujian}/kerjakan', [SiswaUjianController::class, 'kerjakan'])->name('ujian.kerjakan');
    Route::post('ujian/{ujian}/selesai', [SiswaUjianController::class, 'selesai'])->name('ujian.selesai');

    // Nilai
    Route::get('nilai', [SiswaNilaiController::class, 'index'])->name('nilai');

    // Pembayaran
    Route::get('pembayaran', [SiswaPembayaranController::class, 'index'])->name('pembayaran');
    Route::post('pembayaran/{tagihan}/bayar', [SiswaPembayaranController::class, 'bayar'])->name('pembayaran.bayar');
    Route::post('pembayaran/{tagihan}/cek-status', [SiswaPembayaranController::class, 'cekStatus'])->name('pembayaran.cek-status');
    Route::post('pembayaran/{tagihan}/bukti', [SiswaPembayaranController::class, 'unggahBukti'])->name('pembayaran.bukti');

    // Notifikasi
    Route::get('notifikasi', [SiswaNotifikasiController::class, 'index'])->name('notifikasi');
    Route::post('notifikasi/{notifikasi}/baca', [SiswaNotifikasiController::class, 'baca'])->name('notifikasi.baca');
    Route::post('notifikasi/baca-semua', [SiswaNotifikasiController::class, 'bacaSemua'])->name('notifikasi.baca-semua');
});

// ---- Role Guru (termasuk wali kelas) ----
Route::prefix('guru')->name('guru.')->middleware(['auth:guru', 'role:guru'])->group(function () {
    Route::get('/', [GuruDashboardController::class, 'index'])->name('dashboard');

    // Materi
    Route::get('materi', [GuruMateriController::class, 'index'])->name('materi');
    Route::post('materi', [GuruMateriController::class, 'store'])->name('materi.store');
    Route::patch('materi/{materi}/status', [GuruMateriController::class, 'ubahStatus'])->name('materi.status');
    Route::delete('materi/{materi}', [GuruMateriController::class, 'destroy'])->name('materi.destroy');
    Route::get('materi/{materi}/berkas', [GuruMateriController::class, 'berkas'])->name('materi.berkas');

    // Presensi & Izin
    Route::get('presensi', [GuruPresensiController::class, 'index'])->name('presensi');
    Route::post('presensi/buka', [GuruPresensiController::class, 'buka'])->name('presensi.buka');
    Route::get('presensi/{sesi}/data', [GuruPresensiController::class, 'data'])->name('presensi.data');
    Route::post('presensi/{sesi}/tutup', [GuruPresensiController::class, 'tutup'])->name('presensi.tutup');
    Route::patch('presensi/{sesi}/siswa/{siswa}', [GuruPresensiController::class, 'ubah'])->name('presensi.ubah');
    Route::patch('presensi/izin/{izin}', [GuruPresensiController::class, 'keputusanIzin'])->name('presensi.izin.keputusan');
    Route::get('presensi/izin/{izin}/surat', [GuruPresensiController::class, 'suratIzin'])->name('presensi.izin.surat');

    // Tugas
    Route::get('tugas', [GuruTugasController::class, 'index'])->name('tugas');
    Route::post('tugas', [GuruTugasController::class, 'store'])->name('tugas.store');
    Route::put('tugas/{tugas}', [GuruTugasController::class, 'update'])->name('tugas.update');
    Route::delete('tugas/{tugas}', [GuruTugasController::class, 'destroy'])->name('tugas.destroy');
    Route::put('pengumpulan/{pengumpulan}/nilai', [GuruTugasController::class, 'nilai'])->name('tugas.nilai');
    Route::get('pengumpulan/{pengumpulan}/berkas', [GuruTugasController::class, 'berkas'])->name('tugas.berkas');

    // Bank Soal & Ujian
    Route::get('ujian', [GuruUjianController::class, 'index'])->name('ujian');
    Route::post('ujian', [GuruUjianController::class, 'storeUjian'])->name('ujian.store');
    Route::post('ujian/soal', [GuruUjianController::class, 'storeSoal'])->name('ujian.soal.store');
    Route::delete('ujian/soal/{soal}', [GuruUjianController::class, 'destroySoal'])->name('ujian.soal.destroy');

    // Koreksi Ujian
    Route::get('koreksi', [GuruKoreksiController::class, 'index'])->name('koreksi');
    Route::post('koreksi/{ujian}', [GuruKoreksiController::class, 'simpan'])->name('koreksi.simpan');

    // Buku Nilai
    Route::get('nilai', [GuruNilaiController::class, 'index'])->name('nilai');
    Route::post('nilai/{pengampu}/simpan', [GuruNilaiController::class, 'simpan'])->name('nilai.simpan');
    Route::get('nilai/{pengampu}/ekspor', [GuruNilaiController::class, 'ekspor'])->name('nilai.ekspor');
});

// ---- Role Admin ----
Route::prefix('admin')->name('admin.')->middleware(['auth:admin', 'role:admin'])->group(function () {
    Route::get('/', fn () => redirect()->route('admin.dashboard'));
    Route::get('dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Pengguna & Nilai
    Route::resource('siswa', AdminSiswaController::class)->except(['show']);
    Route::resource('guru', AdminGuruController::class)->except(['show']);
    Route::get('impor', [AdminImporController::class, 'index'])->name('impor.index');
    Route::post('impor', [AdminImporController::class, 'proses'])->name('impor.proses');
    Route::get('impor/template/{jenis}', [AdminImporController::class, 'template'])->name('impor.template');
    Route::resource('nilai', AdminNilaiController::class)->except(['show']);

    // Akademik
    Route::patch('tahun-ajaran/{tahunAjaran}/aktifkan', [AdminTahunAjaranController::class, 'aktifkan'])->name('tahun-ajaran.aktifkan');
    Route::resource('tahun-ajaran', AdminTahunAjaranController::class)->except(['show']);
    Route::resource('rombel', AdminRombelController::class)->except(['show']);
    Route::get('wali-kelas', [AdminWaliKelasController::class, 'index'])->name('wali-kelas.index');
    Route::put('wali-kelas/{rombel}', [AdminWaliKelasController::class, 'update'])->name('wali-kelas.update');

    // Kurikulum
    Route::resource('mapel', AdminMapelController::class)->except(['show']);
    Route::resource('plotting-guru', AdminPlottingGuruController::class)
        ->parameters(['plotting-guru' => 'plotting'])
        ->except(['show']);
    Route::resource('jadwal', AdminJadwalController::class)->except(['show']);

    // Ujian Terpusat (CBT Admin)
    Route::get('ujian/token', [AdminUjianController::class, 'token'])->name('ujian.token');
    Route::get('ujian/{ujian}/jadwal', [AdminUjianController::class, 'jadwalIndex'])->name('ujian.jadwal.index');
    Route::post('ujian/{ujian}/jadwal', [AdminUjianController::class, 'jadwalStore'])->name('ujian.jadwal.store');
    Route::post('ujian/{ujian}/jadwal/token-semua', [AdminUjianController::class, 'jadwalTokenSemua'])->name('ujian.jadwal.token-semua');
    Route::get('ujian/jadwal/{sesi}/edit', [AdminUjianController::class, 'jadwalEdit'])->name('ujian.jadwal.edit');
    Route::put('ujian/jadwal/{sesi}', [AdminUjianController::class, 'jadwalUpdate'])->name('ujian.jadwal.update');
    Route::delete('ujian/jadwal/{sesi}', [AdminUjianController::class, 'jadwalDestroy'])->name('ujian.jadwal.destroy');
    Route::patch('ujian/jadwal/{sesi}/token', [AdminUjianController::class, 'jadwalToken'])->name('ujian.jadwal.token');
    Route::resource('ujian', AdminUjianController::class)->except(['show']);

    // Pengumuman
    Route::patch('pengumuman/{pengumuman}/terbit', [AdminPengumumanController::class, 'terbit'])->name('pengumuman.terbit');
    Route::resource('pengumuman', AdminPengumumanController::class)->except(['show']);

    // Pembayaran SPP (Sesi & Verifikasi Admin)
    Route::patch('spp/{spp}/toggle-status', [AdminSppController::class, 'toggleStatus'])->name('spp.toggle-status');
    Route::post('spp/verifikasi/{tagihan}', [AdminSppController::class, 'verifikasi'])->name('spp.verifikasi');
    Route::get('spp/bukti/{pembayaran}', [AdminSppController::class, 'bukti'])->name('spp.bukti');
    Route::resource('spp', AdminSppController::class);
});

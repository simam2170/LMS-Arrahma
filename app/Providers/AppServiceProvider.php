<?php

namespace App\Providers;

use App\Models\Notifikasi;
use App\Models\TahunAjaran;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer(['layouts.siswa', 'partials.menu-siswa', 'layouts.guru', 'layouts.header'], function ($view) {
            $user = auth()->user();
            $tahunAktif = null;
            if (Schema::hasTable('tahun_ajarans')) {
                $tahunAktif = TahunAjaran::where('aktif', true)->first();
            }
            $labelTahun = $tahunAktif
                ? "Tahun Ajaran {$tahunAktif->nama} · Semester {$tahunAktif->semester}"
                : 'Tahun Ajaran 2026/2027 · Semester Ganjil';

            $view->with('labelTahunAjaran', $labelTahun);

            if (! $user) {
                return;
            }

            if ($user->role === 'siswa') {
                $siswaModel = $user->siswa()->with('kelas')->first();
                $unread = Schema::hasTable('notifikasis')
                    ? Notifikasi::where('user_id', $user->id)->whereNull('dibaca_pada')->count()
                    : 0;

                $view->with('siswa', [
                    'nama'  => $siswaModel?->nama ?? $user->name,
                    'kelas' => $siswaModel?->kelas?->nama ?? '-',
                    'nisn'  => $siswaModel?->nisn ?? $user->username ?? '-',
                ])->with('unreadNotifCount', $unread);
            }

            if ($user->role === 'guru') {
                $guruModel = $user->guru()->with('kelas')->first();
                $waliKelas = $guruModel?->kelas?->pluck('nama')->join(', ');

                $view->with('guru', [
                    'nama' => $guruModel?->nama ?? $user->name,
                    'wali' => $waliKelas ?: '-',
                    'nip'  => $guruModel?->nip ?? $user->username ?? '-',
                ]);
            }
        });
    }
}

@php
    // Peran ditentukan dari alamat: /guru/... = guru, selain itu = siswa
    $role = request()->is('guru*') ? 'guru' : 'siswa';
    $menus = [
        'siswa' => [['dashboard','Dashboard'],['presensi','Presensi'],['materi','Materi'],['tugas','Tugas'],['ujian','Ujian'],['nilai','Nilai'],['pembayaran','Pembayaran'],['notifikasi','Notifikasi']],
        'guru'  => [['dashboard','Dashboard'],['materi','Materi'],['presensi','Presensi'],['tugas','Tugas'],['ujian','Ujian'],['koreksi','Koreksi'],['nilai','Nilai']],
    ];
    $menu = $menus[$role];
@endphp
<!DOCTYPE html>
<html lang="id">
    @include('layouts.head')
    <body class="smooth-scroll-yes">
        @include('layouts.preloader')
        @include('layouts.header')
        @include('layouts.breadcrumb')

        @yield('content')

        @include('layouts.footer')
        @include('layouts.script')
    </body>
</html>

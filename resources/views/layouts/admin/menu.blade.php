@php
    // Urutan menu mengikuti activity diagram Admin:
    // #2 Pengguna & nilai, #3 Akademik, #4 Kurikulum, #5 Ujian, #6 Pengumuman
    // Setiap anak menu: [judul, nama route, pola route untuk penanda aktif]
    $menu = [
        ['judul' => 'Pengguna', 'ikon' => 'users', 'id' => 'menu_pengguna', 'anak' => [
            ['Data Siswa', 'admin.siswa.index', 'admin.siswa.*'],
            ['Data Guru', 'admin.guru.index', 'admin.guru.*'],
            ['Impor Excel / PDF', 'admin.impor.index', 'admin.impor.*'],
            ['Nilai per Semester', 'admin.nilai.index', 'admin.nilai.*'],
        ]],
        ['judul' => 'Akademik', 'ikon' => 'calendar', 'id' => 'menu_akademik', 'anak' => [
            ['Tahun Ajaran & Semester', 'admin.tahun-ajaran.index', 'admin.tahun-ajaran.*'],
            ['Kelas & Rombel', 'admin.rombel.index', 'admin.rombel.*'],
            ['Penunjukan Wali Kelas', 'admin.wali-kelas.index', 'admin.wali-kelas.*'],
        ]],
        ['judul' => 'Kurikulum', 'ikon' => 'book-open', 'id' => 'menu_kurikulum', 'anak' => [
            ['Mata Pelajaran', 'admin.mapel.index', 'admin.mapel.*'],
            ['Plotting Guru', 'admin.plotting-guru.index', 'admin.plotting-guru.*'],
            ['Jadwal Pelajaran', 'admin.jadwal.index', 'admin.jadwal.*'],
        ]],
        ['judul' => 'Ujian (CBT)', 'ikon' => 'edit-3', 'id' => 'menu_ujian', 'anak' => [
            ['Jadwal Ujian Terpusat', 'admin.ujian.index', 'admin.ujian.index', 'admin.ujian.create', 'admin.ujian.edit', 'admin.ujian.jadwal.*'],
            ['Kartu & Token Ujian', 'admin.ujian.token', 'admin.ujian.token'],
        ]],
        ['judul' => 'Keuangan', 'ikon' => 'credit-card', 'id' => 'menu_keuangan', 'anak' => [
            ['Sesi & Bayar SPP', 'admin.spp.index', 'admin.spp.*'],
        ]],
    ];
@endphp

<!-- Horizontal Nav -->
<div class="hk-menu">
    <div class="menu-header d-xl-none">
        <span>
            <a class="navbar-brand" href="{{ route('admin.dashboard') }}">
                <img class="brand-img img-fluid" src="{{ asset('assets/jampack/dist/img/brand-sm.svg') }}" alt="brand" />
                <img class="brand-img img-fluid" src="{{ asset('assets/jampack/dist/img/Jampack.svg') }}" alt="brand" />
            </a>
            <button class="btn btn-icon btn-rounded btn-flush-dark flush-soft-hover navbar-toggle">
                <span class="icon"><span class="feather-icon"><i data-feather="x"></i></span></span>
            </button>
        </span>
    </div>

    <div data-simplebar class="nicescroll-bar">
        <div class="menu-content-wrap">
            <div class="container-fluid menu-group">
                <ul class="navbar-nav flex-column">

                    {{-- Dashboard --}}
                    <li class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <a class="nav-link" href="{{ route('admin.dashboard') }}">
                            <span class="nav-icon-wrap"><span class="feather-icon"><i data-feather="home"></i></span></span>
                            <span class="nav-link-text">Dashboard</span>
                        </a>
                    </li>

                    {{-- Menu bertingkat --}}
                    @foreach ($menu as $m)
                        @php
                            // induk aktif kalau salah satu anaknya sedang dibuka
                            $aktif = collect($m['anak'])->contains(fn ($a) => request()->routeIs(...array_slice($a, 2)));
                        @endphp
                        <li class="nav-item {{ $aktif ? 'active' : '' }}">
                            <a class="nav-link" href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#{{ $m['id'] }}">
                                <span class="nav-icon-wrap"><span class="feather-icon"><i data-feather="{{ $m['ikon'] }}"></i></span></span>
                                <span class="nav-link-text">{{ $m['judul'] }}</span>
                            </a>
                            <ul id="{{ $m['id'] }}" class="nav flex-column collapse nav-children">
                                <li class="nav-item"><ul class="nav flex-column">
                                    @foreach ($m['anak'] as $a)
                                        <li class="nav-item {{ request()->routeIs(...array_slice($a, 2)) ? 'active' : '' }}">
                                            <a class="nav-link" href="{{ route($a[1]) }}"><span class="nav-link-text">{{ $a[0] }}</span></a>
                                        </li>
                                    @endforeach
                                </ul></li>
                            </ul>
                        </li>
                    @endforeach

                    {{-- Pengumuman --}}
                    <li class="nav-item {{ request()->routeIs('admin.pengumuman.*') ? 'active' : '' }}">
                        <a class="nav-link" href="{{ route('admin.pengumuman.index') }}">
                            <span class="nav-icon-wrap"><span class="feather-icon"><i data-feather="volume-2"></i></span></span>
                            <span class="nav-link-text">Pengumuman</span>
                        </a>
                    </li>

                    {{-- Keluar --}}
                    <li class="nav-item">
                        <a class="nav-link" href="javascript:void(0);" onclick="document.getElementById('form-keluar').submit();">
                            <span class="nav-icon-wrap"><span class="feather-icon"><i data-feather="log-out"></i></span></span>
                            <span class="nav-link-text">Keluar</span>
                        </a>
                        <form id="form-keluar" method="POST" action="{{ route('logout') }}" class="d-none">
                            @csrf
                        </form>
                    </li>

                </ul>
            </div>
        </div>
    </div>
</div>
<!-- /Horizontal Nav -->

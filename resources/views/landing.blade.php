<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="author" content="MA Ar-Rahma">
    <meta name="description" content="Learning Management System MA Ar-Rahma">
    <title>Beranda – LMS MA Ar-Rahma</title>
    <link rel="shortcut icon" href="{{ asset('lms/assets/img/favicon.png') }}">
    <link rel="stylesheet" href="{{ asset('lms/assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('lms/assets/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('lms/assets/css/animate.css') }}">
    <link rel="stylesheet" href="{{ asset('lms/assets/css/meanmenu.css') }}">
    <link rel="stylesheet" href="{{ asset('lms/assets/css/main.css') }}">
    <link rel="stylesheet" href="{{ asset('lms/assets/css/lms.css') }}">
</head>

<body class="smooth-scroll-yes">
    <!-- Preloader Start -->
    <div id="preloader" class="preloader">
        <div class="animation-preloader">
            <div class="spinner"></div>
            <div class="txt-loading"><span data-text-preloader="A" class="letters-loading">A</span><span
                    data-text-preloader="R" class="letters-loading">R</span><span data-text-preloader="R"
                    class="letters-loading">R</span><span data-text-preloader="A" class="letters-loading">A</span><span
                    data-text-preloader="H" class="letters-loading">H</span><span data-text-preloader="M"
                    class="letters-loading">M</span><span data-text-preloader="A" class="letters-loading">A</span></div>
            <p class="text-center">Loading</p>
        </div>
        <div class="loader">
            <div class="row">
                <div class="col-3 loader-section section-left">
                    <div class="bg"></div>
                </div>
                <div class="col-3 loader-section section-left">
                    <div class="bg"></div>
                </div>
                <div class="col-3 loader-section section-right">
                    <div class="bg"></div>
                </div>
                <div class="col-3 loader-section section-right">
                    <div class="bg"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- GT Back To Top Start -->
    <button id="back-top" class="back-to-top show">
        <i class="fa-regular fa-arrow-up"></i>
    </button>

    <!-- Header-Top-Section Start -->
    <div class="header-top-section">
        <div class="container-fluid">
            <div class="header-top-wrapper">
                <div class="header-left">
                    <ul class="list">
                        <li class="style-2"><span>LMS Resmi</span><i class="fa-solid fa-graduation-cap"></i><a
                                href="{{ route('landing') }}">MA Ar-Rahma</a></li>
                        <li><i class="fa-solid fa-envelope"></i> info@arrahma.sch.id</li>
                        <li><i class="fa-solid fa-clock"></i> Senin–Sabtu, 07.00–15.00</li>
                    </ul>
                </div>
                <div class="header-right">
                    <div class="social-item"><span class="text-white small">{{ $labelTahunAjaran }}</span></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Offcanvas Area Start -->
    <div class="fix-area">
        <div class="offcanvas__info">
            <div class="offcanvas__wrapper">
                <div class="offcanvas__content">
                    <div class="offcanvas__top mb-5 d-flex justify-content-between align-items-center">
                        <div class="offcanvas__logo">
                            <a href="{{ route('landing') }}"><span class="lms-logo">MA <b>Ar-Rahma</b></span></a>
                        </div>
                        <div class="offcanvas__close">
                            <button><i class="fas fa-times"></i></button>
                        </div>
                    </div>
                    <p class="text d-none d-xl-block">Learning Management System MA Ar-Rahma untuk Siswa, Guru, dan
                        Admin Sekolah.</p>
                    <div class="mobile-menu fix mb-3"></div>
                    <div class="mt-3">
                        <a href="{{ route('login') }}" class="theme-btn w-100 justify-content-center">Masuk LMS <i
                                class="fa-solid fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="offcanvas__overlay"></div>

    <!-- Header Section Start -->
    <header id="header-sticky" class="header-1">
        <div class="container-fluid">
            <div class="mega-menu-wrapper">
                <div class="header-main">
                    <div class="header-left">
                        <div class="logo">
                            <a href="{{ route('landing') }}" class="header-logo-2">
                                <span class="lms-logo">MA <b>Ar-Rahma</b></span>
                            </a>
                        </div>
                        <div class="mean__menu-wrapper">
                            <div class="main-menu">
                                <nav id="mobile-menu">
                                    <ul>
                                        <li class="active"><a href="#beranda">Beranda</a></li>
                                        <li><a href="#fitur">Fitur LMS</a></li>
                                        <li><a href="#pengumuman">Pengumuman</a></li>
                                        <li><a href="#portal">Portal</a></li>
                                    </ul>
                                </nav>
                            </div>
                        </div>
                    </div>
                    <div class="header-right d-flex align-items-center mt-0">
                        <div class="header-call-item">
                            <a href="{{ route('login') }}" class="theme-btn">Masuk LMS <i
                                    class="fa-solid fa-arrow-right"></i></a>
                            <div class="header__hamburger my-auto">
                                <div class="sidebar__toggle">
                                    <i class="fa-solid fa-bars-staggered"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Hero Section Start -->
    <section id="beranda" class="hero-section hero-1 bg-cover py-5"
        style="background-image: url({{ asset('lms/assets/img/home-1/hero/bg.jpg') }});">
        <div class="container-fluid py-5">
            <div class="row align-items-center g-4 py-4">
                <div class="col-lg-8">
                    <div class="hero-content">
                        <h6>Portal Pendidikan Digital MA Ar-Rahma</h6>
                        <h1>Learning Management System <span>Terpadu</span></h1>
                        <p>Akses materi pembelajaran, presensi kelas real-time, pengumpulan tugas, ujian berbasis
                            komputer (CBT), transkrip nilai, dan informasi akademik dalam satu platform.</p>
                        <div class="hero-button flex-wrap">
                            <a href="{{ route('login') }}" class="theme-btn">Masuk ke Portal LMS <i
                                    class="fa-solid fa-arrow-right"></i></a>
                            <a href="#pengumuman" class="theme-btn style-2">Lihat Pengumuman <i
                                    class="fa-solid fa-bullhorn"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Statistik & Fitur LMS -->
    <section id="fitur" class="section-padding fix lms-bg">
        <div class="container">
            <div class="row g-4 mb-5">
                @foreach([
                        ['Siswa Aktif', $stats['siswa'], 'fa-graduation-cap'],
                        ['Guru Pengajar', $stats['guru'], 'fa-chalkboard-user'],
                        ['Kelas / Rombel', $stats['rombel'], 'fa-users'],
                    ] as $s)
                    <div class="col-md-6 col-xl-3">
                        <div class="lms-card lms-stat">
                            <div class="ico"><i class="fa-solid {{ $s[2] }}"></i></div>
                            <div>
                                <h3>{{ $s[1] }}</h3>
                                <p>{{ $s[0] }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div id="portal" class="row g-4 mb-5">
                <div class="col-lg-4">
                    <div class="lms-card d-flex flex-column justify-content-between">
                        <div>
                            <span class="lms-pill info mb-3">Portal Siswa</span>
                            <h3>Belajar &amp; Evaluasi</h3>
                            <p>Check-in presensi mandiri, akses modul &amp; video ajar, kumpulkan tugas, kerjakan ujian
                                CBT, pantau nilai rapor sementara, dan cek tagihan sekolah.</p>
                        </div>
                        <a href="{{ auth('siswa')->check() ? route('siswa.dashboard') : route('login') }}"
                            class="theme-btn mt-3">
                            {{ auth('siswa')->check() ? 'Buka Portal Siswa' : 'Login Siswa' }} <i
                                class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="lms-card d-flex flex-column justify-content-between">
                        <div>
                            <span class="lms-pill ok mb-3">Portal Guru</span>
                            <h3>Mengajar &amp; Penilaian</h3>
                            <p>Kelola modul materi sesuai TP/ATP, buka sesi presensi kode dinamis, buat tugas berubrik,
                                kelola bank soal CBT, koreksi esai, dan ekspor e-Rapor.</p>
                        </div>
                        <a href="{{ auth('guru')->check() ? route('guru.dashboard') : route('login') }}"
                            class="theme-btn mt-3">
                            {{ auth('guru')->check() ? 'Buka Portal Guru' : 'Login Guru' }} <i
                                class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Pengumuman Publik -->
            <div id="pengumuman" class="lms-card">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
                    <h3 class="mb-0">Pengumuman Sekolah</h3>
                    <a href="{{ route('login') }}" class="lms-pill info">Masuk untuk info kelas</a>
                </div>
                @if($pengumumans->isEmpty())
                    <p class="mb-0 text-muted">Belum ada pengumuman yang diterbitkan.</p>
                @else
                    <div class="row g-4">
                        @foreach($pengumumans as $p)
                            <div class="col-md-6 col-lg-4">
                                <div class="border rounded-3 overflow-hidden h-100 d-flex flex-column bg-white">
                                    @if($p->gambar)
                                        <a href="javascript:void(0)" class="d-block" data-bs-toggle="modal" data-bs-target="#modalPoster-{{ $p->id }}">
                                            <img src="{{ asset('storage/' . $p->gambar) }}" alt="{{ $p->judul }}" class="w-100" style="height: 280px; object-fit: cover;">
                                        </a>
                                    @else
                                        <div class="d-flex align-items-center justify-content-center lms-bg" style="height: 180px;">
                                            <i class="fa-solid fa-bullhorn fa-2x" style="color: var(--theme);"></i>
                                        </div>
                                    @endif
                                    <div class="p-3 d-flex flex-column justify-content-between flex-grow-1">
                                        <div>
                                            <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                                                <span class="lms-pill info">{{ $p->kategori ?? 'Umum' }}</span>
                                                <small class="text-muted">{{ ($p->tanggal_terbit ?? $p->created_at)->format('d M Y') }}</small>
                                            </div>
                                            <h5 class="mb-1" style="color: var(--header);">{{ $p->judul }}</h5>
                                            @if($p->isi)
                                                <small class="text-muted d-block">{{ \Illuminate\Support\Str::limit($p->isi, 110) }}</small>
                                            @endif
                                        </div>
                                        @if($p->gambar)
                                            <button type="button" class="lms-btn-sm mt-3 align-self-start" data-bs-toggle="modal" data-bs-target="#modalPoster-{{ $p->id }}">
                                                Lihat Poster <i class="fa-solid fa-expand ms-1"></i>
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            @if($p->gambar)
                                <div class="modal fade" id="modalPoster-{{ $p->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-lg modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">{{ $p->judul }}</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                            </div>
                                            <div class="modal-body text-center">
                                                <img src="{{ asset('storage/' . $p->gambar) }}" alt="{{ $p->judul }}" class="img-fluid rounded">
                                                @if($p->isi)
                                                    <p class="mt-3 mb-0 text-start">{{ $p->isi }}</p>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer-section fix bg-cover"
        style="background-image: url({{ asset('lms/assets/img/home-1/footer-bg.jpg') }});">
        <div class="container">
            <div class="footer-wrapper">
                <div class="row">
                    <div class="col-xl-12">
                        <div class="footer-item">
                            <h2 class="text">MA Ar-Rahma – Learning Management System</h2>
                            <div class="footer-list-item">
                                <a href="{{ route('landing') }}"><span class="lms-logo lms-logo-white">MA
                                        <b>Ar-Rahma</b></span></a>
                                <ul class="footer-list">
                                    <li><a href="#beranda">Beranda</a></li>
                                    <li><a href="#fitur">Fitur LMS</a></li>
                                    <li><a href="#pengumuman">Pengumuman</a></li>
                                    <li><a href="{{ route('login') }}">Masuk LMS</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <div class="footer-bottom">
        <div class="container">
            <div class="footer-wrapper">
                <p>Copyright© <span>MA AR-RAHMA</span> Hak cipta dilindungi.</p>
            </div>
        </div>
    </div>

    <script src="{{ asset('lms/assets/js/jquery-3.7.1.min.js') }}"></script>
    <script src="{{ asset('lms/assets/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('lms/assets/js/jquery.meanmenu.min.js') }}"></script>
    <script src="{{ asset('lms/assets/js/main.js') }}"></script>
</body>

</html>
<!DOCTYPE html>
<html lang="id">
    <!--<< Header Area >>-->
    <head>
       <!-- ========== Meta Tags ========== -->
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="author" content="MA Ar-Rahma">
        <meta name="description" content="LMS MA Ar-Rahma">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <!-- ======== Page title ============ -->
        <title>@yield('title') – LMS MA Ar-Rahma</title>
        <!--<< Favcion >>-->
         <link rel="shortcut icon" href="{{ asset('lms/assets/img/favicon.png') }}">
        <!--<< Bootstrap min.css >>-->
        <link rel="stylesheet" href="{{ asset('lms/assets/css/bootstrap.min.css') }}">
        <!--<< All Min Css >>-->
        <link rel="stylesheet" href="{{ asset('lms/assets/css/all.min.css') }}">
        <!--<< Animate.css >>-->
        <link rel="stylesheet" href="{{ asset('lms/assets/css/animate.css') }}">
        <!--<< Magnific Popup.css >>-->
        <link rel="stylesheet" href="{{ asset('lms/assets/css/magnific-popup.css') }}">
        <!--<< MeanMenu.css >>-->
        <link rel="stylesheet" href="{{ asset('lms/assets/css/meanmenu.css') }}">
         <!--<< Odometer.css >>-->
        <link rel="stylesheet" href="{{ asset('lms/assets/css/odometer.css') }}">
        <!--<< Swiper Bundle.css >>-->
        <link rel="stylesheet" href="{{ asset('lms/assets/css/swiper-bundle.min.css') }}">
        <!--<< Nice Select.css >>-->
        <link rel="stylesheet" href="{{ asset('lms/assets/css/nice-select.css') }}">
        <!--<< Main.css >>-->
        <link rel="stylesheet" href="{{ asset('lms/assets/css/main.css') }}">
        <link rel="stylesheet" href="{{ asset('lms/assets/css/lms.css') }}">
        @stack('styles')
                            
    </head>
    <body class="smooth-scroll-yes">

       
        
        <!-- Preloader Start -->
        <div id="preloader" class="preloader">
            <div class="animation-preloader">
                <div class="spinner">                
                </div>
                <div class="txt-loading"><span data-text-preloader="A" class="letters-loading">A</span><span data-text-preloader="R" class="letters-loading">R</span><span data-text-preloader="R" class="letters-loading">R</span><span data-text-preloader="A" class="letters-loading">A</span><span data-text-preloader="H" class="letters-loading">H</span><span data-text-preloader="M" class="letters-loading">M</span><span data-text-preloader="A" class="letters-loading">A</span></div>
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

        <!-- GT MouseCursor Start -->
        <div class="mouseCursor cursor-outer"></div>
        <div class="mouseCursor cursor-inner"></div>

        <!-- Header-Top-Section Start -->
        <div class="header-top-section"><div class="container-fluid"><div class="header-top-wrapper">
            <div class="header-left"><ul class="list">
                <li class="style-2"><span>Portal Siswa</span><i class="fa-solid fa-graduation-cap"></i><a href="{{ route('siswa.dashboard') }}">{{ $siswa['nama'] ?? 'Ahmad Fauzi' }}</a></li>
                <li><i class="fa-solid fa-users"></i> Kelas {{ $siswa['kelas'] ?? 'XI IPA 1' }}</li>
                <li><i class="fa-solid fa-id-card"></i> NISN {{ $siswa['nisn'] ?? '0012345678' }}</li>
            </ul></div>
            <div class="header-right"><div class="social-item"><span class="text-white small">{{ $labelTahunAjaran ?? 'Tahun Ajaran 2026/2027 · Semester Ganjil' }}</span></div></div>
        </div></div></div>

        <!-- Offcanvas Area Start -->
        <div class="fix-area">
            <div class="offcanvas__info">
                <div class="offcanvas__wrapper">
                    <div class="offcanvas__content">
                        <div class="offcanvas__top mb-5 d-flex justify-content-between align-items-center">
                            <div class="offcanvas__logo">
                                <a href="index.html">
                                    <span class="lms-logo">MA <b>Ar-Rahma</b></span>
                                </a>
                            </div>
                            <div class="offcanvas__close">
                                <button>
                                <i class="fas fa-times"></i>
                                </button>
                            </div>
                        </div>
                        <p class="text d-none d-xl-block">Learning Management System MA Ar-Rahma. Belajar, presensi, tugas, ujian, dan nilai dalam satu portal.</p>
                        <div class="mobile-menu fix mb-3"></div>
                        <div class="offcanvas__contact d-xl-block">
                            <h4 class="d-xl-block">Contact Info</h4>
                            <ul class="d-xl-block">
<li class="d-flex align-items-center"><div class="offcanvas__contact-icon"><i class="fal fa-map-marker-alt"></i></div><div class="offcanvas__contact-text"><a href="#">Alamat MA Ar-Rahma</a></div></li>
<li class="d-flex align-items-center"><div class="offcanvas__contact-icon"><i class="fal fa-envelope"></i></div><div class="offcanvas__contact-text"><a href="mailto:info@arrahma.sch.id">info@arrahma.sch.id</a></div></li>
<li class="d-flex align-items-center"><div class="offcanvas__contact-icon"><i class="fal fa-clock"></i></div><div class="offcanvas__contact-text"><a href="#">Senin–Sabtu, 07.00–15.00</a></div></li></ul>
                            <div class="social-icon d-flex align-items-center">
                                <a href="#"><i class="fab fa-facebook-f"></i></a>
                                <a href="#"><i class="fab fa-twitter"></i></a>
                                <a href="#"><i class="fab fa-youtube"></i></a>
                                <a href="#"><i class="fab fa-linkedin-in"></i></a>
                            </div>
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
                                <a href="index.html" class="header-logo-2">
                                    <span class="lms-logo">MA <b>Ar-Rahma</b></span>
                                </a>
                            </div>
                            <div class="mean__menu-wrapper">
                                <div class="main-menu">
                                    <nav id="mobile-menu"><ul>
<li class="{{ request()->routeIs('siswa.dashboard') ? 'active' : '' }}"><a href="{{ route('siswa.dashboard') }}">Dashboard</a></li>
<li class="{{ request()->routeIs('siswa.presensi') ? 'active' : '' }}"><a href="{{ route('siswa.presensi') }}">Presensi</a></li>
<li class="{{ request()->routeIs('siswa.materi') ? 'active' : '' }}"><a href="{{ route('siswa.materi') }}">Materi</a></li>
<li class="{{ request()->routeIs('siswa.tugas') ? 'active' : '' }}"><a href="{{ route('siswa.tugas') }}">Tugas</a></li>
<li class="{{ request()->routeIs('siswa.ujian*') ? 'active' : '' }}"><a href="{{ route('siswa.ujian') }}">Ujian</a></li>
<li class="{{ request()->routeIs('siswa.nilai') ? 'active' : '' }}"><a href="{{ route('siswa.nilai') }}">Nilai</a></li>
<li class="{{ request()->routeIs('siswa.pembayaran') ? 'active' : '' }}"><a href="{{ route('siswa.pembayaran') }}">Pembayaran</a></li>
<li class="{{ request()->routeIs('siswa.notifikasi') ? 'active' : '' }}"><a href="{{ route('siswa.notifikasi') }}">Notifikasi<span class="lms-notif notif-count {{ ($unreadNotifCount ?? 0) ? '' : 'lms-hide' }}">{{ $unreadNotifCount ?? 0 }}</span></a></li>
</ul>
</nav>
                                </div>
                            </div> 
                        </div>
                        <div class="header-right d-flex align-items-center mt-0">
                            <div class="header-call-item">
                                <a href="#" class="main-header__search search-toggler">
                                <i class="fa-regular fa-magnifying-glass"></i>
                            </a>
                                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="theme-btn border-0">
                                        Keluar <i class="fa-solid fa-arrow-right-from-bracket"></i>
                                    </button>
                                </form>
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

        <!-- Search Area Start -->
        <div class="search-popup">
            <div class="search-popup__overlay search-toggler"></div>
            <div class="search-popup__content">
                <form role="search" method="get" class="search-popup__form" action="#">
                    <input type="text" id="search" name="search" placeholder="Search Here...">
                    <button type="submit" aria-label="search submit" class="search-btn">
                        <span><i class="fa-regular fa-magnifying-glass"></i></span>
                    </button>
                </form>
            </div>
        </div>

        <!-- Breadcrumb-Wrapper Section Start -->
        <section class="breadcrumb-wrapper fix bg-cover" style="background-image: url({{ asset('lms/assets/img/inner-page/breadcrumb.jpg') }});">
            <div class="shape"><img src="{{ asset('lms/assets/img/inner-page/shape.png') }}" alt="img"></div>
            <div class="container"><div class="page-heading">
                <h1 class="breadcrumb-title">@yield('title')</h1>
                <ul class="breadcrumb-list"><li><a href="{{ route('siswa.dashboard') }}">Beranda</a></li><li><i class="fa-solid fa-chevron-right"></i></li><li>@yield('title')</li></ul>
            </div></div>
        </section>

        @yield('content')


        <footer class="footer-section fix bg-cover" style="background-image: url({{ asset('lms/assets/img/home-1/footer-bg.jpg') }});">
            <div class="container"><div class="footer-wrapper"><div class="row"><div class="col-xl-12"><div class="footer-item">
                <h2 class="text">MA Ar-Rahma – Learning Management System</h2>
                <div class="footer-list-item">
                    <a href="{{ route('siswa.dashboard') }}"><span class="lms-logo lms-logo-white">MA <b>Ar-Rahma</b></span></a>
                    <ul class="footer-list">
                        <li><a href="{{ route('siswa.dashboard') }}">Dashboard</a></li><li><a href="{{ route('siswa.materi') }}">Materi</a></li>
                        <li><a href="{{ route('siswa.tugas') }}">Tugas</a></li><li><a href="{{ route('siswa.ujian') }}">Ujian</a></li><li><a href="{{ route('siswa.nilai') }}">Nilai</a></li>
                    </ul>
                </div>
            </div></div></div></div></div>
        </footer>

        <!--Footer-Bottom Section Start -->
        <div class="footer-bottom">
            <div class="container">
                <div class="footer-wrapper">
                    <p>
                        Copyright© <span>MA AR-RAHMA</span> Hak cipta dilindungi.
                    </p>
                    
                </div>
            </div>
        </div>

        <!--<< All JS Plugins >>-->
        <script src="{{ asset('lms/assets/js/jquery-3.7.1.min.js') }}"></script>
        <!--<< Viewport Js >>-->
        <script src="{{ asset('lms/assets/js/viewport.jquery.js') }}"></script>
        <!--<< Bootstrap Js >>-->
        <script src="{{ asset('lms/assets/js/bootstrap.bundle.min.js') }}"></script>
        <!--<< nice-selec Js >>-->
        <script src="{{ asset('lms/assets/js/jquery.nice-select.min.js') }}"></script>
        <!--<< Waypoints Js >>-->
        <script src="{{ asset('lms/assets/js/jquery.waypoints.js') }}"></script>
         <!--<< Odometer Js >>-->
        <script src="{{ asset('lms/assets/js/odometer.min.js') }}"></script>
        <!--<< Swiper Slider Js >>-->
        <script src="{{ asset('lms/assets/js/swiper-bundle.min.js') }}"></script>
        <!--<< MeanMenu Js >>-->
        <script src="{{ asset('lms/assets/js/jquery.meanmenu.min.js') }}"></script>
        <!--<< Magnific Popup Js >>-->
        <script src="{{ asset('lms/assets/js/jquery.magnific-popup.min.js') }}"></script>
        <!--<< Wow Animation Js >>-->
        <script src="{{ asset('lms/assets/js/wow.min.js') }}"></script>
         <!--<< circle-progress Js >>-->
        <script src="{{ asset('lms/assets/js/circle-progress.js') }}"></script>
        <!--<< Wow gsap Js >>-->
        <script src="{{ asset('lms/assets/js/gsap.js') }}"></script>
         <!--<< Wow lenis.min. Js >>-->
         <script src="{{ asset('lms/assets/js/lenis.min.js') }}"></script>
         <!--<< Wow ScrollTrigger.min. Js >>-->
         <script src="{{ asset('lms/assets/js/ScrollTrigger.min.js') }}"></script>
         <!--<< Wow SplitText.min. Js >>-->
         <script src="{{ asset('lms/assets/js/SplitText.min.js') }}"></script>
        <!--<< Main.js >>-->
        <script src="{{ asset('lms/assets/js/main.js') }}"></script>
        <script src="{{ asset('lms/assets/js/lms.js') }}"></script>
        @stack('scripts')
    </body>
</html>
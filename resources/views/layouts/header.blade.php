<!-- Header-Top-Section Start -->
        <div class="header-top-section"><div class="container-fluid"><div class="header-top-wrapper">
            <div class="header-left"><ul class="list">
            @if($role === 'guru')
                <li class="style-2"><span>Portal Guru</span><i class="fa-solid fa-chalkboard-user"></i><a href="{{ route('guru.dashboard') }}">{{ $guru['nama'] ?? 'Rina Wulandari, S.Pd' }}</a></li>
                <li><i class="fa-solid fa-user-tie"></i> Wali Kelas {{ $guru['wali'] ?? 'XI IPA 1' }}</li>
                <li><i class="fa-solid fa-id-card"></i> NIP {{ $guru['nip'] ?? '199001012015032001' }}</li>
            @else
                <li class="style-2"><span>Portal Siswa</span><i class="fa-solid fa-graduation-cap"></i><a href="{{ route('siswa.dashboard') }}">{{ $siswa['nama'] ?? 'Ahmad Fauzi' }}</a></li>
                <li><i class="fa-solid fa-users"></i> Kelas {{ $siswa['kelas'] ?? 'XI IPA 1' }}</li>
                <li><i class="fa-solid fa-id-card"></i> NISN {{ $siswa['nisn'] ?? '0012345678' }}</li>
            @endif
            </ul></div>
            <div class="header-right"><div class="social-item"><span class="text-white small">Tahun Ajaran 2026/2027 · Semester Ganjil</span></div></div>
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
@foreach($menu as $m)
<li class="{{ request()->routeIs($role.'.'.$m[0].'*') ? 'active' : '' }}"><a href="{{ route($role.'.'.$m[0]) }}">{{ $m[1] }}@if($m[0] === 'notifikasi')<span class="lms-notif notif-count">4</span>@endif</a></li>
@endforeach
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
                                <a href="{{ route('login') }}" class="theme-btn">Keluar <i class="fa-solid fa-arrow-right-from-bracket"></i></a>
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

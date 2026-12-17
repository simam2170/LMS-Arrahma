<!-- Top Navbar -->
<nav class="hk-navbar navbar navbar-expand-xl navbar-light fixed-top">
    <div class="container-fluid">
        <!-- Start Nav -->
        <div class="nav-start-wrap">
            <a class="navbar-brand d-xl-flex d-none" href="{{ url('/admin/dashboard') }}">
                <img class="brand-img img-fluid" src="{{ asset('assets/jampack/dist/img/brand-sm.svg') }}" alt="brand" />
                <img class="brand-img img-fluid" src="{{ asset('assets/jampack/dist/img/Jampack.svg') }}" alt="brand" />
            </a>
            <button class="btn btn-icon btn-rounded btn-flush-dark flush-soft-hover navbar-toggle d-xl-none">
                <span class="icon"><span class="feather-icon"><i data-feather="align-left"></i></span></span>
            </button>
        </div>

        <!-- End Nav -->
        <div class="nav-end-wrap">
            <ul class="navbar-nav flex-row">
                <li class="nav-item">
                    <div class="dropdown dropdown-notifications">
                        <a href="#" class="btn btn-icon btn-rounded btn-flush-dark flush-soft-hover dropdown-toggle no-caret" data-bs-toggle="dropdown" data-dropdown-animation role="button" aria-haspopup="true" aria-expanded="false">
                            <span class="icon"><span class="position-relative"><span class="feather-icon"><i data-feather="bell"></i></span></span></span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end p-0">
                            <h6 class="dropdown-header px-4 fs-6">Notifikasi</h6>
                            <div class="dropdown-body p-3 text-center text-muted">Belum ada notifikasi</div>
                        </div>
                    </div>
                </li>
                <li class="nav-item">
                    <div class="dropdown ps-2">
                        <a class="dropdown-toggle no-caret" href="#" role="button" data-bs-display="static" data-bs-toggle="dropdown" data-dropdown-animation data-bs-auto-close="outside" aria-expanded="false">
                            <div class="avatar avatar-rounded avatar-xs">
                                <img src="{{ asset('assets/jampack/dist/img/avatar12.jpg') }}" alt="user" class="avatar-img">
                            </div>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end">
                            <div class="p-2">
                                <div class="media">
                                    <div class="media-head me-2">
                                        <div class="avatar avatar-primary avatar-sm avatar-rounded">
                                            <span class="initial-wrap">{{ strtoupper(substr(auth()->user()->name ?? 'Admin', 0, 1)) }}</span>
                                        </div>
                                    </div>
                                    <div class="media-body">
                                        <div class="fw-medium">{{ auth()->user()->name ?? 'Admin' }}</div>
                                        <div class="fs-7">{{ auth()->user()->email ?? '' }}</div>
                                    </div>
                                </div>
                            </div>
                            <div class="dropdown-divider"></div>
                            @if (Route::has('logout'))
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item">Keluar</button>
                                </form>
                            @else
                                <a class="dropdown-item" href="#">Keluar</a>
                            @endif
                        </div>
                    </div>
                </li>
            </ul>
        </div>
    </div>
</nav>
<!-- /Top Navbar -->

        <!-- Breadcrumb-Wrapper Section Start -->
        <section class="breadcrumb-wrapper fix bg-cover" style="background-image: url({{ asset('lms/assets/img/inner-page/breadcrumb.jpg') }});">
            <div class="shape"><img src="{{ asset('lms/assets/img/inner-page/shape.png') }}" alt="img"></div>
            <div class="container"><div class="page-heading">
                <h1 class="breadcrumb-title">@yield('title')</h1>
                <ul class="breadcrumb-list"><li><a href="{{ route($dashboardRoute) }}">Beranda</a></li><li><i class="fa-solid fa-chevron-right"></i></li><li>@yield('title')</li></ul>
            </div></div>
        </section>

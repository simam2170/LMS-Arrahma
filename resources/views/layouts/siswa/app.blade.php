<!DOCTYPE html>
<html lang="id">
@include('layouts.lms.head')
    <body class="smooth-scroll-yes">
@include('layouts.lms.preloader')
@include('layouts.siswa.navbar')
@include('layouts.lms.breadcrumb', ['dashboardRoute' => 'siswa.dashboard'])

        @yield('content')

@include('layouts.siswa.footer')
@include('layouts.lms.scripts')
    </body>
</html>

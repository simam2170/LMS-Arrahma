<!DOCTYPE html>
<html lang="id">
@include('layouts.lms.head', ['titleSuffix' => ' – Guru'])
    <body class="smooth-scroll-yes">
@include('layouts.lms.preloader')
@include('layouts.guru.navbar')
@include('layouts.lms.breadcrumb', ['dashboardRoute' => 'guru.dashboard'])

        @yield('content')

@include('layouts.guru.footer')
@include('layouts.lms.scripts')
    </body>
</html>

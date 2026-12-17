<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - LMS Sekolah</title>

    <!-- CSS Jampack -->
    <link href="{{ asset('assets/jampack/dist/css/style.css') }}" rel="stylesheet" type="text/css">
    @stack('styles')
</head>
<body>
    <div class="hk-wrapper" data-layout="horizontal" data-layout-style="default" data-menu="light" data-footer="simple">

        @include('layouts.admin.navbar')
        @include('layouts.admin.menu')
        <div id="hk_menu_backdrop" class="hk-menu-backdrop"></div>

        <!-- Main Content -->
        <div class="hk-pg-wrapper">
            <div class="container-xxl">
                @yield('content')
            </div>
            @include('layouts.admin.footer')
        </div>
    </div>

    <!-- JS Jampack -->
    <script src="{{ asset('assets/jampack/vendors/jquery/dist/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/jampack/vendors/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/jampack/dist/js/feather.min.js') }}"></script>
    <script src="{{ asset('assets/jampack/dist/js/dropdown-bootstrap-extended.js') }}"></script>
    <script src="{{ asset('assets/jampack/vendors/simplebar/dist/simplebar.min.js') }}"></script>
    <script src="{{ asset('assets/jampack/dist/js/init.js') }}"></script>
    @stack('scripts')
</body>
</html>

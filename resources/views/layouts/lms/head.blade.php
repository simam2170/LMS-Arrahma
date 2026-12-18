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
        <title>@yield('title'){{ $titleSuffix ?? '' }} – LMS MA Ar-Rahma</title>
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

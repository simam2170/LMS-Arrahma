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
        @if($role === 'guru')<script src="{{ asset('lms/assets/js/guru.js') }}"></script>@endif
        @stack('scripts')

<footer class="footer-section fix bg-cover" style="background-image: url({{ asset('lms/assets/img/home-1/footer-bg.jpg') }});">
            <div class="container"><div class="footer-wrapper"><div class="row"><div class="col-xl-12"><div class="footer-item">
                <h2 class="text">MA Ar-Rahma – Learning Management System</h2>
                <div class="footer-list-item">
                    <a href="{{ route($role.'.dashboard') }}"><span class="lms-logo lms-logo-white">MA <b>Ar-Rahma</b></span></a>
                    <ul class="footer-list">@foreach(array_slice($menu, 0, 5) as $m)<li><a href="{{ route($role.'.'.$m[0]) }}">{{ $m[1] }}</a></li>@endforeach</ul>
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

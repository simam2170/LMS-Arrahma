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

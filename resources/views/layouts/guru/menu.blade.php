                                    <nav id="mobile-menu"><ul>
<li class="{{ request()->routeIs('guru.dashboard') ? 'active' : '' }}"><a href="{{ route('guru.dashboard') }}">Dashboard</a></li>
<li class="{{ request()->routeIs('guru.materi') ? 'active' : '' }}"><a href="{{ route('guru.materi') }}">Materi</a></li>
<li class="{{ request()->routeIs('guru.presensi') ? 'active' : '' }}"><a href="{{ route('guru.presensi') }}">Presensi</a></li>
<li class="{{ request()->routeIs('guru.tugas') ? 'active' : '' }}"><a href="{{ route('guru.tugas') }}">Tugas</a></li>
<li class="{{ request()->routeIs('guru.ujian') ? 'active' : '' }}"><a href="{{ route('guru.ujian') }}">Ujian</a></li>
<li class="{{ request()->routeIs('guru.koreksi') ? 'active' : '' }}"><a href="{{ route('guru.koreksi') }}">Koreksi</a></li>
<li class="{{ request()->routeIs('guru.nilai') ? 'active' : '' }}"><a href="{{ route('guru.nilai') }}">Nilai</a></li>
</ul>
</nav>

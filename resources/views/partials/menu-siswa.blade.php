<ul class="lms-side-menu">
  @foreach([['dashboard','Dashboard','fa-house'],['presensi','Presensi','fa-user-check'],['materi','Materi','fa-book-open'],['tugas','Tugas','fa-pen-to-square'],['ujian','Ujian','fa-file-pen'],['nilai','Nilai','fa-chart-line'],['pembayaran','Pembayaran','fa-wallet'],['notifikasi','Notifikasi','fa-bell'],] as $m)
  <li class="{{ request()->routeIs('siswa.'.$m[0]) ? 'active' : '' }}">
    <a href="{{ route('siswa.'.$m[0]) }}"><i class="fa-solid {{ $m[2] }}"></i> {{ $m[1] }}@if($m[0]==='notifikasi')<span class="lms-notif notif-count {{ ($unreadNotifCount ?? 0) ? '' : 'lms-hide' }}">{{ $unreadNotifCount ?? 0 }}</span>@endif</a>
  </li>
  @endforeach
</ul>

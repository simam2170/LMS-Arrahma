@extends('layouts.guru')
@section('title','Dashboard Guru')
@section('content')
@php
$stat=[['Kelas Diampu','4','fa-users'],['Perlu Dikoreksi','23','fa-pen-to-square'],['Ujian Aktif','1','fa-file-pen'],['Izin Menunggu','2','fa-envelope-open-text']];
$jadwal=['Senin'=>[['07.00–08.30','Matematika','XI IPA 1','R.201'],['10.15–11.45','Matematika','XI IPA 2','R.202']],'Selasa'=>[['08.30–10.00','Matematika','XII IPA 1','R.301']],'Rabu'=>[['07.00–08.30','Matematika','XI IPA 2','R.202'],['10.15–11.45','Matematika','X IPA 1','R.101']],'Kamis'=>[['08.30–10.00','Matematika','XI IPA 1','R.201'],['10.15–11.45','Matematika','XII IPA 1','R.301']],'Jumat'=>[['07.00–08.30','Wali Kelas','XI IPA 1','R.201']],'Sabtu'=>[['07.00–09.00','Proyek P5','XI IPA 1','Aula']]];
$koreksi=[['Latihan Limit Fungsi','XI IPA 1','12 belum dinilai'],['Laporan Praktikum','XI IPA 2','8 belum dinilai'],['Proyek P5 Kebun','XI IPA 1','3 belum dinilai']];
$kelas=[['XI IPA 1',82,'Bab 4 – Limit'],['XI IPA 2',74,'Bab 3 – Fungsi'],['XII IPA 1',91,'Bab 6 – Integral'],['X IPA 1',58,'Bab 2 – Eksponen']];
$hari=['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Senin'][now()->dayOfWeekIso-1];
@endphp
<section class="section-padding fix lms-bg"><div class="container">
  <div class="row g-4 mb-4">@foreach($stat as $s)<div class="col-md-6 col-xxl-3"><div class="lms-card lms-stat"><div class="ico"><i class="fa-solid {{ $s[2] }}"></i></div><div><h3>{{ $s[1] }}</h3><p>{{ $s[0] }}</p></div></div></div>@endforeach</div>
  <div class="row g-4">
    <div class="col-lg-8"><div class="lms-card"><h3>Jadwal Mengajar</h3>
      <div class="nav lms-tabs">@foreach($jadwal as $h=>$j)<button type="button" class="nav-link {{ $h==$hari?'active':'' }}" data-bs-toggle="tab" data-bs-target="#j-{{ $loop->index }}">{{ $h }}</button>@endforeach</div>
      <div class="tab-content">@foreach($jadwal as $h=>$j)<div class="tab-pane fade {{ $h==$hari?'show active':'' }}" id="j-{{ $loop->index }}">
        @foreach($j as $r)<div class="lms-item"><div><h5>{{ $r[1] }} – {{ $r[2] }}</h5><small>{{ $r[3] }}</small></div><span class="lms-pill info">{{ $r[0] }}</span></div>@endforeach</div>@endforeach</div>
    </div></div>
    <div class="col-lg-4"><div class="lms-card"><h3>Perlu Dikoreksi</h3>
      @foreach($koreksi as $k)<div class="lms-item"><div><h5>{{ $k[0] }}</h5><small>{{ $k[1] }}</small></div><span class="lms-pill warn">{{ $k[2] }}</span></div>@endforeach
      <a href="{{ route('guru.tugas') }}" class="theme-btn mt-3">Buka Tugas <i class="fa-solid fa-arrow-right"></i></a></div></div>
    <div class="col-12"><div class="lms-card"><h3>Progres Belajar per Kelas</h3><div class="row g-4">
      @foreach($kelas as $k)<div class="col-md-6"><div class="d-flex justify-content-between mb-1"><b style="color:var(--header)">{{ $k[0] }}</b><span>{{ $k[2] }} · {{ $k[1] }}%</span></div><div class="progress"><div class="progress-bar" style="width:{{ $k[1] }}%"></div></div></div>@endforeach
    </div></div></div>
  </div>
</div></section>
@endsection

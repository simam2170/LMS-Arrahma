@extends('layouts.siswa')
@section('title','Ujian & Kuis (CBT)')
@section('content')
@php
$ujian=[['Kuis Harian: Fungsi Komposisi','Matematika','Kuis','Hari ini, 10.00',20,5,'buka'],['PTS Ganjil','Fisika','PTS','14 Des 2026, 07.30',90,40,'segera'],['PTS Ganjil','Bahasa Arab','PTS','15 Des 2026, 07.30',90,40,'segera'],['PAS Ganjil','Matematika','PAS','21 Des 2026, 07.30',120,50,'segera'],['Kuis Harian: Thaharah','Fiqih','Kuis','2 Des 2026',15,10,'selesai']];
$p=['buka'=>['Sedang dibuka','ok'],'segera'=>['Belum dimulai','warn'],'selesai'=>['Selesai · Nilai 90','info']];
@endphp
<section class="section-padding fix lms-bg"><div class="container"><div class="row g-4">
@foreach($ujian as $u)<div class="col-lg-6"><div class="lms-card">
  <div class="d-flex justify-content-between gap-2"><span class="lms-pill info">{{ $u[2] }}</span><span class="lms-pill {{ $p[$u[6]][1] }}">{{ $p[$u[6]][0] }}</span></div>
  <h4 class="mt-3">{{ $u[0] }}</h4>
  <p class="mb-1"><i class="fa-solid fa-book me-1"></i>{{ $u[1] }} &nbsp; <i class="fa-regular fa-calendar me-1"></i>{{ $u[3] }}</p>
  <p><i class="fa-regular fa-clock me-1"></i>{{ $u[4] }} menit &nbsp; <i class="fa-solid fa-list-ol me-1"></i>{{ $u[5] }} soal</p>
  @if($u[6]=='buka')<a href="{{ route('siswa.ujian.kerjakan') }}" class="theme-btn">Mulai Mengerjakan <i class="fa-solid fa-arrow-right"></i></a>@endif
</div></div>@endforeach
</div></div></section>
@endsection

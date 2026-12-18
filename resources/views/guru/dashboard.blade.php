@extends('layouts.guru.app')
@section('title','Dashboard Guru')
@section('content')
<section class="section-padding fix lms-bg"><div class="container">
  <div class="row g-4 mb-4">@foreach($stat as $s)<div class="col-md-6 col-xxl-3"><div class="lms-card lms-stat"><div class="ico"><i class="fa-solid {{ $s[2] }}"></i></div><div><h3>{{ $s[1] }}</h3><p>{{ $s[0] }}</p></div></div></div>@endforeach</div>
  <div class="row g-4">
    <div class="col-lg-8"><div class="lms-card"><h3>Jadwal Mengajar</h3>
      <div class="nav lms-tabs">@foreach($jadwal as $h=>$j)<button type="button" class="nav-link {{ $h==$hari?'active':'' }}" data-bs-toggle="tab" data-bs-target="#j-{{ $loop->index }}">{{ $h }}</button>@endforeach</div>
      <div class="tab-content">@foreach($jadwal as $h=>$j)<div class="tab-pane fade {{ $h==$hari?'show active':'' }}" id="j-{{ $loop->index }}">
        @forelse($j as $r)<div class="lms-item"><div><h5>{{ $r[1] }} â€“ {{ $r[2] }}</h5><small>{{ $r[3] }}</small></div><span class="lms-pill info">{{ $r[0] }}</span></div>@empty<p class="mb-0 text-muted">Tidak ada jadwal mengajar hari {{ $h }}.</p>@endforelse</div>@endforeach</div>
    </div></div>
    <div class="col-lg-4"><div class="lms-card"><h3>Perlu Dikoreksi</h3>
      @forelse($koreksi as $k)<div class="lms-item"><div><h5>{{ $k[0] }}</h5><small>{{ $k[1] }}</small></div><span class="lms-pill warn">{{ $k[2] }}</span></div>@empty<p class="mb-0 text-muted">Semua tugas sudah dinilai.</p>@endforelse
      <a href="{{ route('guru.tugas') }}" class="theme-btn mt-3">Buka Tugas <i class="fa-solid fa-arrow-right"></i></a></div></div>
    <div class="col-12"><div class="lms-card"><h3>Progres Belajar per Kelas</h3><div class="row g-4">
      @forelse($kelas as $k)<div class="col-md-6"><div class="d-flex justify-content-between mb-1"><b style="color:var(--header)">{{ $k[0] }}</b><span>{{ $k[2] }} Â· {{ $k[1] }}%</span></div><div class="progress"><div class="progress-bar" style="width:{{ $k[1] }}%"></div></div></div>@empty<div class="col-12"><p class="mb-0 text-muted">Belum ada kelas ajar.</p></div>@endforelse
    </div></div></div>
  </div>
</div></section>
@endsection

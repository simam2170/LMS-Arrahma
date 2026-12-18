@extends('layouts.siswa.app')
@section('title','Dashboard')
@section('content')
<section class="section-padding fix lms-bg"><div class="container">
  <div class="row g-4 mb-4">
    @foreach($stat as $s)<div class="col-md-6 col-xl-3"><div class="lms-card lms-stat"><div class="ico"><i class="fa-solid {{ $s[2] }}"></i></div><div><h3>{{ $s[1] }}</h3><p>{{ $s[0] }}</p></div></div></div>@endforeach
  </div>
  <div class="row g-4">
    <div class="col-lg-8"><div class="lms-card">
      <h3>Jadwal Pelajaran <small class="fs-6 text-muted">Kelas {{ $namaKelas ?? '-' }}</small></h3>
      <div class="nav lms-tabs">@foreach($jadwal as $h=>$j)<button type="button" class="nav-link {{ $h==$hariIni?'active':'' }}" data-bs-toggle="tab" data-bs-target="#h-{{ $loop->index }}">{{ $h }}</button>@endforeach</div>
      <div class="tab-content">@foreach($jadwal as $h=>$j)
        <div class="tab-pane fade {{ $h==$hariIni?'show active':'' }}" id="h-{{ $loop->index }}">
          @forelse($j as $r)<div class="lms-item"><div><h5>{{ $r[1] }}</h5><small>{{ $r[2] }} Â· {{ $r[3] }}</small></div><span class="lms-pill info">{{ $r[0] }}</span></div>@empty<p class="mb-0 text-muted">Tidak ada jadwal hari {{ $h }}.</p>@endforelse
        </div>@endforeach</div>
    </div></div>
    <div class="col-lg-4"><div class="lms-card">
      <h3>Tugas Mendekati Tenggat</h3>
      @forelse($todo as $t)<div class="lms-item"><div><h5>{{ $t[0] }}</h5><small>{{ $t[1] }} Â· {{ $t[2] }}</small></div><span class="lms-pill {{ $t[4] }}">{{ $t[3] }}</span></div>@empty<p class="mb-0 text-muted">Tidak ada tugas mendekati tenggat.</p>@endforelse
      <a href="{{ route('siswa.tugas') }}" class="theme-btn mt-3">Semua Tugas <i class="fa-solid fa-arrow-right"></i></a>
    </div></div>
    <div class="col-12"><div class="lms-card">
      <h3>Pengumuman Sekolah</h3>
      @forelse($info as $a)<div class="lms-item"><div><h5>{{ $a[0] }}</h5><small>{{ $a[1] }}</small></div><span class="lms-pill">{{ $a[2] }}</span></div>@empty<p class="mb-0 text-muted">Belum ada pengumuman.</p>@endforelse
    </div></div>
  </div>
</div></section>
@endsection

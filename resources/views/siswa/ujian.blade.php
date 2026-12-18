@extends('layouts.siswa.app')
@section('title','Ujian & Kuis (CBT)')
@section('content')
<section class="section-padding fix lms-bg"><div class="container">
  @if(session('info'))<div class="alert alert-info">{{ session('info') }}</div>@endif
  @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif

  <div class="row g-4">
  @forelse($ujians as $u)
    @php
      $p = $percobaans->get($u->id);
      if ($p && $p->status === 'selesai') {
          $st = 'selesai';
          $pill = ['Selesai Â· Nilai ' . ($p->nilai ?? 0), 'info'];
      } elseif ($u->mulai_pada->isFuture()) {
          $st = 'segera';
          $pill = ['Belum dimulai', 'warn'];
      } elseif ($u->selesai_pada->isPast()) {
          $st = 'tutup';
          $pill = ['Waktu habis', 'bad'];
      } else {
          $st = 'buka';
          $pill = ['Sedang dibuka', 'ok'];
      }
    @endphp
    <div class="col-lg-6"><div class="lms-card">
      <div class="d-flex justify-content-between gap-2"><span class="lms-pill info">{{ strtoupper($u->jenis) }}</span><span class="lms-pill {{ $pill[1] }}">{{ $pill[0] }}</span></div>
      <h4 class="mt-3">{{ $u->nama }}</h4>
      <p class="mb-1"><i class="fa-solid fa-book me-1"></i>{{ $u->pengampuKelas->mataPelajaran->nama ?? '-' }} &nbsp; <i class="fa-regular fa-calendar me-1"></i>{{ $u->mulai_pada->format('d M Y, H.i') }}</p>
      <p><i class="fa-regular fa-clock me-1"></i>{{ $u->durasi_menit }} menit &nbsp; <i class="fa-solid fa-list-ol me-1"></i>{{ $u->soal_ujians_count }} soal</p>
      @if($st === 'buka' && $u->soal_ujians_count > 0)
        <a href="{{ route('siswa.ujian.kerjakan', $u) }}" class="theme-btn">{{ $p ? 'Lanjutkan Mengerjakan' : 'Mulai Mengerjakan' }} <i class="fa-solid fa-arrow-right"></i></a>
      @endif
    </div></div>
  @empty
    <div class="col-12"><div class="lms-card text-center">Belum ada ujian untuk kelas kamu.</div></div>
  @endforelse
  </div>
</div></section>
@endsection

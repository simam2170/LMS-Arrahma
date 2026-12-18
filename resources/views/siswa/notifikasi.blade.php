@extends('layouts.siswa.app')
@section('title','Notifikasi')
@section('content')
@php
$ikonMap = [
  'kelas'      => 'fa-chalkboard-user',
  'tugas'      => 'fa-book-open',
  'tenggat'    => 'fa-hourglass-half',
  'deadline'   => 'fa-hourglass-half',
  'ujian'      => 'fa-file-pen',
  'pengumuman' => 'fa-bullhorn',
];
@endphp
<section class="section-padding fix lms-bg"><div class="container"><div class="lms-card">
  <div class="d-flex flex-wrap justify-content-between gap-3 mb-3">
    <div class="lms-tabs mb-0">@foreach(['all'=>'Semua','kelas'=>'Kelas','tugas'=>'Tugas','tenggat'=>'Tenggat','ujian'=>'Ujian'] as $k=>$l)<button type="button" data-filter="{{ $k }}" class="{{ $loop->first?'active':'' }}">{{ $l }}</button>@endforeach</div>
    <button type="button" id="baca-semua" data-url="{{ route('siswa.notifikasi.baca-semua') }}" class="theme-btn">Tandai semua dibaca</button>
  </div>
  @forelse($notifikasis as $i)
    <div class="lms-notif-item {{ $i->dibaca_pada ? '' : 'unread' }}" data-status="{{ $i->jenis }}" data-url="{{ route('siswa.notifikasi.baca', $i) }}">
      <div class="ico"><i class="fa-solid {{ $ikonMap[$i->jenis] ?? 'fa-bell' }}"></i></div>
      <div class="flex-grow-1"><h5 class="mb-1" style="color:var(--header)">{{ $i->judul }}</h5><small>{{ $i->isi }}</small></div>
      <small class="text-nowrap">{{ $i->created_at->diffForHumans() }}</small>
    </div>
  @empty
    <p class="text-center text-muted mb-0">Belum ada notifikasi.</p>
  @endforelse
</div></div></section>
@endsection

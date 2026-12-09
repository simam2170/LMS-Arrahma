@extends('layouts.siswa')
@section('title','Notifikasi')
@section('content')
@php
$n=[['kelas','fa-chalkboard-user','Kelas Matematika dimulai 15 menit lagi','Bu Rina · R.201','10 menit lalu',1],
['tugas','fa-book-open','Tugas baru: Proyek P5 Kebun Sekolah','Batas pengumpulan Senin, 23.59','1 jam lalu',1],
['deadline','fa-hourglass-half','Tenggat besok: Latihan Soal Limit Fungsi','Segera kumpulkan sebelum 23.59','3 jam lalu',1],
['ujian','fa-file-pen','Jadwal PTS Fisika: 14 Des 2026, 07.30','Durasi 90 menit, 40 soal','Kemarin',1],
['tugas','fa-pen','Tugas dinilai: Esai Sumpah Pemuda (88)','Lihat catatan guru di menu Tugas','2 hari lalu',0],
['kelas','fa-chalkboard-user','Jadwal Fisika pindah ke Lab IPA','Perubahan hari Selasa','3 hari lalu',0]];
@endphp
<section class="section-padding fix lms-bg"><div class="container"><div class="lms-card">
  <div class="d-flex flex-wrap justify-content-between gap-3 mb-3">
    <div class="lms-tabs mb-0">@foreach(['all'=>'Semua','kelas'=>'Kelas','tugas'=>'Tugas','deadline'=>'Tenggat','ujian'=>'Ujian'] as $k=>$l)<button type="button" data-filter="{{ $k }}" class="{{ $loop->first?'active':'' }}">{{ $l }}</button>@endforeach</div>
    <button type="button" id="baca-semua" class="theme-btn">Tandai semua dibaca</button>
  </div>
  @foreach($n as $i)<div class="lms-notif-item {{ $i[5]?'unread':'' }}" data-status="{{ $i[0] }}"><div class="ico"><i class="fa-solid {{ $i[1] }}"></i></div><div class="flex-grow-1"><h5 class="mb-1" style="color:var(--header)">{{ $i[2] }}</h5><small>{{ $i[3] }}</small></div><small class="text-nowrap">{{ $i[4] }}</small></div>@endforeach
</div></div></section>
@endsection

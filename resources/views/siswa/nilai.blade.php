@extends('layouts.siswa')
@section('title','Transkrip Nilai & Rapor Sementara')
@section('content')
@php
$kktp=75;
$nilai=[['Matematika',85,80,78,null],['Fisika',72,70,68,null],['Kimia',88,85,90,null],['Biologi',90,86,84,null],['Bahasa Indonesia',88,90,86,null],['Bahasa Inggris',80,78,82,null],['Bahasa Arab',70,72,null,null],['Fiqih',92,90,88,null],['Aqidah Akhlak',90,94,92,null],['Informatika',95,90,88,null]];
$avg=fn($r)=>round(collect([$r[1],$r[2],$r[3],$r[4]])->filter(fn($v)=>$v!==null)->avg(),1);
$tuntas=collect($nilai)->filter(fn($r)=>$avg($r)>=$kktp)->count();
@endphp
<section class="section-padding fix lms-bg"><div class="container">
  <div class="row g-4 mb-4">
    <div class="col-md-4"><div class="lms-card lms-stat"><div class="ico"><i class="fa-solid fa-chart-line"></i></div><div><h3>{{ number_format(collect($nilai)->avg($avg),1,',','.') }}</h3><p>Rata-rata sementara</p></div></div></div>
    <div class="col-md-4"><div class="lms-card lms-stat"><div class="ico"><i class="fa-solid fa-circle-check"></i></div><div><h3>{{ $tuntas }}/{{ count($nilai) }}</h3><p>Mapel tuntas KKTP</p></div></div></div>
    <div class="col-md-4"><div class="lms-card lms-stat"><div class="ico"><i class="fa-solid fa-bullseye"></i></div><div><h3>{{ $kktp }}</h3><p>Batas KKTP</p></div></div></div>
  </div>
  <div class="lms-card"><h3>Rekap Nilai per Mata Pelajaran</h3><div class="lms-wrap"><table class="lms-table">
    <thead><tr><th>Mata Pelajaran</th><th>Tugas</th><th>Ulangan Harian</th><th>PTS</th><th>PAS</th><th>Nilai Akhir</th><th>KKTP</th><th>Status</th></tr></thead>
    <tbody>@foreach($nilai as $r)@php $a=$avg($r); @endphp<tr><td><b>{{ $r[0] }}</b></td><td>{{ $r[1] }}</td><td>{{ $r[2] }}</td><td>{{ $r[3] ?? '–' }}</td><td>{{ $r[4] ?? '–' }}</td><td><b>{{ $a }}</b></td><td>{{ $kktp }}</td>
      <td><span class="lms-pill {{ $a>=$kktp?'ok':'bad' }}">{{ $a>=$kktp?'Tuntas':'Belum tuntas' }}</span></td></tr>@endforeach</tbody></table></div>
    <p class="small mt-3 mb-0">Nilai bersifat sementara dan diperbarui otomatis setiap guru menginput penilaian. Kolom "–" berarti belum dilaksanakan.</p></div>
</div></section>
@endsection

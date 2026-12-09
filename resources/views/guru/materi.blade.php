@extends('layouts.guru')
@section('title','Manajemen Modul & Bahan Ajar')
@section('content')
@php $materi=[['Modul Limit Fungsi','PDF','XI IPA 1','Bab 4','TP 4.1','ATP 4','Terbit','ok'],['Video Limit Tak Hingga','Video','XI IPA 1','Bab 4','TP 4.2','ATP 4','Terjadwal 12 Des','warn'],['Slide Turunan','Slide','XI IPA 2','Bab 5','TP 5.1','ATP 5','Draf','bad'],['Tautan Simulasi GeoGebra','Tautan','XII IPA 1','Bab 6','TP 6.2','ATP 6','Terbit','ok']]; @endphp
<section class="section-padding fix lms-bg"><div class="container"><div class="row g-4">
  <div class="col-lg-5"><div class="lms-card lms-form"><h3>Unggah Materi</h3>
    <form enctype="multipart/form-data">@csrf<div class="row g-3">
      <div class="col-12"><label>Judul</label><input class="form-control" name="judul"></div>
      <div class="col-md-6"><label>Kelas</label><select name="kelas"><option>XI IPA 1</option><option>XI IPA 2</option><option>XII IPA 1</option><option>X IPA 1</option></select></div>
      <div class="col-md-6"><label>Jenis</label><select name="jenis"><option>PDF</option><option>Video</option><option>Slide</option><option>Tautan</option></select></div>
      <div class="col-md-4"><label>Bab</label><input class="form-control" name="bab" placeholder="Bab 4"></div>
      <div class="col-md-4"><label>TP</label><input class="form-control" name="tp" placeholder="TP 4.1"></div>
      <div class="col-md-4"><label>ATP</label><input class="form-control" name="atp" placeholder="ATP 4"></div>
      <div class="col-12"><label>Berkas atau tautan</label><input type="file" class="form-control mb-2" name="berkas"><input type="url" class="form-control" name="tautan" placeholder="https://..."></div>
      <div class="col-12"><label>Jadwal rilis</label><input type="datetime-local" class="form-control" name="rilis"></div>
      <div class="col-12"><button class="theme-btn" type="button">Simpan Materi <i class="fa-solid fa-upload"></i></button></div>
    </div></form></div></div>
  <div class="col-lg-7"><div class="lms-card"><h3>Daftar Materi</h3><div class="lms-wrap"><table class="lms-table">
    <thead><tr><th>Judul</th><th>Jenis</th><th>Kelas</th><th>Bab · TP · ATP</th><th>Status</th></tr></thead>
    <tbody>@foreach($materi as $m)<tr><td><b>{{ $m[0] }}</b></td><td>{{ $m[1] }}</td><td>{{ $m[2] }}</td><td>{{ $m[3] }} · {{ $m[4] }} · {{ $m[5] }}</td><td><span class="lms-pill {{ $m[7] }}">{{ $m[6] }}</span></td></tr>@endforeach</tbody></table></div></div></div>
</div></div></section>
@endsection

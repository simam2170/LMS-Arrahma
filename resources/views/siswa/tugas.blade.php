@extends('layouts.siswa')
@section('title','Tugas & Proyek P5')
@section('content')
@php
$tugas=[['Latihan Soal Limit Fungsi','Matematika','Besok, 23.59','belum',null,null],
['Laporan Praktikum Kinematika','Fisika','Jumat, 23.59','revisi',null,'Tambahkan analisis grafik v–t dan perbaiki kesimpulan.'],
['Proyek P5: Kebun Sekolah','P5','Senin, 23.59','belum',null,null],
['Rangkuman Bab 2','Fiqih','2 Des 2026','dikumpulkan',null,null],
['Esai Sumpah Pemuda','Bahasa Indonesia','28 Nov 2026','dinilai','88','Argumen kuat, perhatikan ejaan.']];
$st=['belum'=>['Belum dikumpulkan','bad'],'dikumpulkan'=>['Menunggu penilaian','warn'],'dinilai'=>['Sudah dinilai','ok'],'revisi'=>['Perlu revisi','info']];
$riwayat=[['09 Des 2026 08.12','Laporan Praktikum Kinematika','laporan_v2.pdf','Terkirim ulang'],['06 Des 2026 20.41','Laporan Praktikum Kinematika','laporan_v1.pdf','Dikembalikan'],['02 Des 2026 19.05','Rangkuman Bab 2','foto_catatan.jpg','Terkirim'],['27 Nov 2026 21.30','Esai Sumpah Pemuda','esai.docx','Dinilai']];
@endphp
<section class="section-padding fix lms-bg"><div class="container">
  <div class="lms-tabs">@foreach(['all'=>'Semua','belum'=>'Belum','dikumpulkan'=>'Dikumpulkan','revisi'=>'Revisi','dinilai'=>'Dinilai'] as $k=>$l)<button type="button" data-filter="{{ $k }}" class="{{ $loop->first?'active':'' }}">{{ $l }}</button>@endforeach</div>
  <div class="row g-4 mb-5">@foreach($tugas as $t)
    <div class="col-lg-6" data-status="{{ $t[3] }}"><div class="lms-card">
      <div class="d-flex justify-content-between gap-2"><h4>{{ $t[0] }}</h4><span class="lms-pill {{ $st[$t[3]][1] }}">{{ $st[$t[3]][0] }}</span></div>
      <p class="mb-2"><i class="fa-solid fa-book me-1"></i>{{ $t[1] }} &nbsp; <i class="fa-regular fa-clock me-1"></i>{{ $t[2] }}</p>
      @if($t[4])<p class="mb-2">Nilai: <b class="text-dark">{{ $t[4] }}</b></p>@endif
      @if($t[5])<div class="lms-note"><b>Catatan guru:</b> {{ $t[5] }}</div>@endif
      @if(in_array($t[3],['belum','revisi']))<button class="theme-btn mt-3" data-bs-toggle="modal" data-bs-target="#modalTugas">{{ $t[3]=='revisi'?'Kirim Revisi':'Kumpulkan' }} <i class="fa-solid fa-upload"></i></button>@endif
    </div></div>@endforeach</div>
  <div class="lms-card"><h3>Riwayat Pengumpulan</h3><div class="lms-wrap"><table class="lms-table"><thead><tr><th>Waktu</th><th>Tugas</th><th>Berkas</th><th>Status</th></tr></thead>
    <tbody>@foreach($riwayat as $r)<tr><td>{{ $r[0] }}</td><td>{{ $r[1] }}</td><td>{{ $r[2] }}</td><td>{{ $r[3] }}</td></tr>@endforeach</tbody></table></div></div>
</div></section>
<div class="modal fade" id="modalTugas" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><form class="modal-content lms-form" id="form-tugas" enctype="multipart/form-data">@csrf
  <div class="modal-header"><h5 class="modal-title">Kumpulkan Tugas</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
  <div class="modal-body">
    <label>Jenis pengumpulan</label><select id="jenis-tugas" name="jenis" class="mb-3"><option value="dokumen">Dokumen</option><option value="foto">Foto catatan</option><option value="kode">Kode</option><option value="tautan">Tautan</option></select>
    <div data-jenis="dokumen" class="mb-3"><input type="file" name="dokumen" class="form-control" accept=".pdf,.doc,.docx,.ppt,.pptx"></div>
    <div data-jenis="foto" class="mb-3 lms-hide"><input type="file" name="foto" class="form-control" accept="image/*" data-preview="#prev-tugas"><img id="prev-tugas" class="lms-hide mt-2 rounded" style="max-height:140px" alt="Pratinjau"></div>
    <div data-jenis="kode" class="mb-3 lms-hide"><textarea name="kode" rows="5" style="font-family:monospace" placeholder="Tempel kode di sini"></textarea></div>
    <div data-jenis="tautan" class="mb-3 lms-hide"><input type="url" name="tautan" class="form-control" placeholder="https://..."></div>
    <label>Catatan untuk guru</label><textarea name="catatan" rows="2"></textarea><div id="hasil-tugas" class="mt-3"></div>
  </div>
  <div class="modal-footer"><button type="submit" class="theme-btn">Kirim <i class="fa-solid fa-paper-plane"></i></button></div>
</form></div></div>
@endsection

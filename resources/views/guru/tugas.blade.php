@extends('layouts.guru')
@section('title','Pembuatan & Penilaian Tugas')
@section('content')
@php $kumpul=[['Ahmad Fauzi','laporan_ahmad.pdf','09 Des 08.12','Menunggu'],['Aisyah Putri','aisyah.docx','08 Des 21.40','Menunggu'],['Budi Santoso','budi.jpg','08 Des 19.02','Dinilai 85'],['Citra Dewi','–','Belum mengumpulkan','Belum']]; @endphp
<section class="section-padding fix lms-bg"><div class="container"><div class="row g-4">
  <div class="col-lg-5"><div class="lms-card lms-form"><h3>Buat Tugas</h3><form>@csrf<div class="row g-3">
    <div class="col-12"><label>Judul</label><input class="form-control" value="Laporan Praktikum Kinematika"></div>
    <div class="col-md-6"><label>Kelas</label><select><option>XI IPA 1</option><option>XI IPA 2</option></select></div>
    <div class="col-md-6"><label>Jenis</label><select><option>Individu</option><option>Kelompok</option><option>Proyek P5</option></select></div>
    <div class="col-12"><label>Tenggat</label><input type="datetime-local" class="form-control"></div>
    <div class="col-12"><label>Rubrik penilaian (bobot)</label><div id="rubrik-list">
      <div class="d-flex gap-2 mb-2"><input class="form-control" value="Ketepatan konsep"><input type="number" class="form-control sm" value="40"></div>
      <div class="d-flex gap-2 mb-2"><input class="form-control" value="Analisis data"><input type="number" class="form-control sm" value="40"></div>
      <div class="d-flex gap-2 mb-2"><input class="form-control" value="Kerapian"><input type="number" class="form-control sm" value="20"></div></div>
      <button type="button" id="add-rubrik" class="lms-btn-sm">+ Tambah kriteria</button></div>
    <div class="col-12"><button class="theme-btn" type="button">Terbitkan Tugas <i class="fa-solid fa-paper-plane"></i></button></div></div></form></div></div>
  <div class="col-lg-7"><div class="lms-card"><h3>Pengumpulan: Laporan Praktikum <small class="fs-6 text-muted">XI IPA 1</small></h3><div class="lms-wrap"><table class="lms-table">
    <thead><tr><th>Siswa</th><th>Berkas</th><th>Waktu</th><th>Status</th><th></th></tr></thead><tbody>
    @foreach($kumpul as $k)<tr><td><b>{{ $k[0] }}</b></td><td>{{ $k[1] }}</td><td>{{ $k[2] }}</td><td><span class="lms-pill {{ $k[3]=='Belum'?'bad':(str_starts_with($k[3],'Dinilai')?'ok':'warn') }}">{{ $k[3] }}</span></td>
      <td>@if($k[3]!='Belum')<button type="button" class="lms-btn-sm btn-nilai" data-nama="{{ $k[0] }}" data-bs-toggle="modal" data-bs-target="#modalNilai">Nilai</button>@endif</td></tr>@endforeach</tbody></table></div></div></div>
</div></div></section>
<div class="modal fade" id="modalNilai" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><form class="modal-content lms-form"><div class="modal-header"><h5 class="modal-title">Nilai: <span id="nm-siswa"></span></h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
  <div class="modal-body">
    <p><a href="#" class="lms-pill info"><i class="fa-solid fa-file me-1"></i>Buka berkas siswa</a></p>
    @foreach([['Ketepatan konsep',40],['Analisis data',40],['Kerapian',20]] as $r)<div class="d-flex justify-content-between align-items-center mb-2"><span>{{ $r[0] }} (maks {{ $r[1] }})</span><input type="number" class="form-control sm rub" min="0" max="{{ $r[1] }}" data-max="{{ $r[1] }}" value="0"></div>@endforeach
    <div class="lms-note"><b>Nilai akhir: <span id="nilai-total">0</span></b></div>
    <label class="mt-3">Umpan balik / catatan revisi</label><textarea rows="3" placeholder="Tulis komentar untuk siswa"></textarea>
  </div><div class="modal-footer"><button type="button" class="theme-btn" data-bs-dismiss="modal">Simpan Nilai</button></div></form></div></div>
@endsection

@extends('layouts.siswa')
@section('title','Presensi')
@section('content')
@php $riwayat=[['09 Des 2026','Matematika','Hadir','ok'],['08 Des 2026','Fisika','Hadir','ok'],['08 Des 2026','Bahasa Indonesia','Izin','info'],['05 Des 2026','Informatika','Sakit','warn'],['04 Des 2026','Kimia','Hadir','ok'],['03 Des 2026','Sejarah','Alpa','bad']]; @endphp
<section class="section-padding fix lms-bg"><div class="container"><div class="row g-4">
  <div class="col-lg-6"><div class="lms-card lms-form">
    <h3>Presensi Mandiri</h3>
    <div class="lms-item"><div><h5>Matematika – Bu Rina</h5><small>07.00–08.30 · R.201</small></div><span class="lms-pill ok">Sesi dibuka</span></div>
    <form id="form-checkin" data-url="{{ route('siswa.presensi.absen') }}" class="mt-3" autocomplete="off">@csrf
      <label for="kode-sesi">Kode sesi dari guru</label>
      <input type="text" id="kode-sesi" class="form-control mb-3" maxlength="6" placeholder="Contoh: A7K29X" style="text-transform:uppercase;letter-spacing:4px;font-size:20px">
      <button type="submit" id="btn-checkin" class="theme-btn">Check-in Hadir <i class="fa-solid fa-check"></i></button>
      <div id="hasil-checkin" class="mt-3"></div>
    </form>
  </div></div>
  <div class="col-lg-6"><div class="lms-card lms-form">
    <h3>Ajukan Izin / Sakit</h3>
    <form id="form-izin" enctype="multipart/form-data">@csrf
      <div class="row g-3">
        <div class="col-md-6"><label>Jenis</label><select name="jenis"><option>Sakit</option><option>Izin</option></select></div>
        <div class="col-md-6"><label>Tanggal</label><input type="date" name="tanggal" class="form-control" required></div>
        <div class="col-12"><label>Keterangan</label><textarea name="keterangan" rows="3" placeholder="Tuliskan alasan" required></textarea></div>
        <div class="col-12"><label>Foto surat izin/sakit</label><input type="file" name="surat" class="form-control" accept="image/*,.pdf" data-preview="#prev-surat">
          <img id="prev-surat" class="lms-hide mt-2 rounded" style="max-height:160px" alt="Pratinjau surat"></div>
        <div class="col-12"><button class="theme-btn" type="submit">Kirim Pengajuan <i class="fa-solid fa-paper-plane"></i></button><div id="hasil-izin" class="mt-3"></div></div>
      </div>
    </form>
  </div></div>
  <div class="col-12"><div class="lms-card"><h3>Riwayat Presensi</h3><div class="lms-wrap"><table class="lms-table">
    <thead><tr><th>Tanggal</th><th>Mata Pelajaran</th><th>Status</th></tr></thead>
    <tbody>@foreach($riwayat as $r)<tr><td>{{ $r[0] }}</td><td>{{ $r[1] }}</td><td><span class="lms-pill {{ $r[3] }}">{{ $r[2] }}</span></td></tr>@endforeach</tbody></table></div></div></div>
</div></div></section>
@endsection

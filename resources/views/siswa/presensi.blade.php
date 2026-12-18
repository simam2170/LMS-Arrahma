@extends('layouts.siswa.app')
@section('title','Presensi')
@section('content')
@php
  $pill = ['hadir' => 'ok', 'izin' => 'info', 'sakit' => 'warn', 'alpa' => 'bad'];
@endphp
<section class="section-padding fix lms-bg"><div class="container">
  @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
  @if($errors->any())<div class="alert alert-danger">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif

  <div class="row g-4">
  <div class="col-lg-6"><div class="lms-card lms-form">
    <h3>Presensi Mandiri</h3>
    @if($sesiAktif)
      <div class="lms-item">
        <div><h5>{{ $sesiAktif->guru->nama ?? 'Guru Kelas' }} Â· Pertemuan {{ $sesiAktif->pertemuan }}</h5><small>{{ $sesiAktif->mulai_pada->format('H.i') }}â€“{{ $sesiAktif->berakhir_pada->format('H.i') }}</small></div>
        <span class="lms-pill ok">Sesi dibuka</span>
      </div>
    @else
      <div class="lms-item">
        <div><h5>Belum ada sesi terbuka</h5><small>Tunggu guru membuka sesi presensi di kelas.</small></div>
        <span class="lms-pill">Sesi ditutup</span>
      </div>
    @endif
    <form id="form-checkin" data-url="{{ route('siswa.presensi.absen') }}" class="mt-3" autocomplete="off">@csrf
      <label for="kode-sesi">Kode sesi dari guru</label>
      <input type="text" id="kode-sesi" name="kode" class="form-control mb-3" maxlength="6" placeholder="Contoh: A7K29X" style="text-transform:uppercase;letter-spacing:4px;font-size:20px">
      <button type="submit" id="btn-checkin" class="theme-btn">Check-in Hadir <i class="fa-solid fa-check"></i></button>
      <div id="hasil-checkin" class="mt-3"></div>
    </form>
  </div></div>
  <div class="col-lg-6"><div class="lms-card lms-form">
    <h3>Ajukan Izin / Sakit</h3>
    <form id="form-izin" method="POST" action="{{ route('siswa.presensi.izin') }}" enctype="multipart/form-data">@csrf
      <div class="row g-3">
        <div class="col-md-6"><label>Jenis</label><select name="jenis"><option value="sakit">Sakit</option><option value="izin">Izin</option></select></div>
        <div class="col-md-6"><label>Tanggal</label><input type="date" name="tanggal" class="form-control" value="{{ old('tanggal', now()->toDateString()) }}" required></div>
        <div class="col-12"><label>Keterangan</label><textarea name="keterangan" rows="3" placeholder="Tuliskan alasan" required>{{ old('keterangan') }}</textarea></div>
        <div class="col-12"><label>Foto surat izin/sakit</label><input type="file" name="surat" class="form-control" accept="image/*,.pdf" data-preview="#prev-surat">
          <img id="prev-surat" class="lms-hide mt-2 rounded" style="max-height:160px" alt="Pratinjau surat"></div>
        <div class="col-12"><button class="theme-btn" type="submit">Kirim Pengajuan <i class="fa-solid fa-paper-plane"></i></button><div id="hasil-izin" class="mt-3"></div></div>
      </div>
    </form>
  </div></div>
  <div class="col-12"><div class="lms-card"><h3>Riwayat Presensi</h3><div class="lms-wrap"><table class="lms-table">
    <thead><tr><th>Tanggal</th><th>Sesi / Guru</th><th>Status</th></tr></thead>
    <tbody>
    @forelse($riwayat as $r)
      <tr>
        <td>{{ ($r->waktu_absen ?? $r->sesiPresensi?->mulai_pada ?? $r->created_at)->format('d M Y') }}</td>
        <td>Pertemuan {{ $r->sesiPresensi?->pertemuan ?? '-' }} Â· {{ $r->sesiPresensi?->guru?->nama ?? '-' }}</td>
        <td><span class="lms-pill {{ $pill[$r->status] ?? 'info' }}">{{ ucfirst($r->status) }}</span></td>
      </tr>
    @empty
      <tr><td colspan="3" class="text-center">Belum ada riwayat presensi.</td></tr>
    @endforelse
    </tbody></table></div></div></div>
</div></div></section>
@endsection

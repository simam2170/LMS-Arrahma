@extends('layouts.siswa')
@section('title','Pembayaran')
@section('content')
@php
$rp=fn($n)=>'Rp '.number_format($n,0,',','.');
$st=['belum'=>['Belum dibayar','bad'],'menunggu'=>['Menunggu verifikasi','warn'],'lunas'=>['Lunas','ok']];
$stp=['menunggu'=>['Menunggu verifikasi','warn'],'berhasil'=>['Berhasil','ok'],'ditolak'=>['Ditolak','bad']];
$metodeLabel=['va'=>'Virtual Account','qris'=>'QRIS','manual'=>'Transfer manual'];
@endphp
<section class="section-padding fix lms-bg"><div class="container">
  @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
  @if($errors->any())<div class="alert alert-danger">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif

  <div class="row g-4 mb-4">
    <div class="col-md-4"><div class="lms-card lms-stat"><div class="ico"><i class="fa-solid fa-wallet"></i></div><div><h3>{{ $rp($belum) }}</h3><p>Total belum dibayar</p></div></div></div>
    <div class="col-md-4"><div class="lms-card lms-stat"><div class="ico"><i class="fa-solid fa-circle-check"></i></div><div><h3>{{ $rp($lunas) }}</h3><p>Sudah dibayar</p></div></div></div>
    <div class="col-md-4"><div class="lms-card lms-stat"><div class="ico"><i class="fa-solid fa-calendar-day"></i></div><div><h3>{{ $jatuhTempoTerdekat }}</h3><p>Jatuh tempo terdekat</p></div></div></div>
  </div>
  <div class="lms-tabs">@foreach(['all'=>'Semua','belum'=>'Belum dibayar','menunggu'=>'Menunggu verifikasi','lunas'=>'Lunas'] as $k=>$l)<button type="button" data-filter="{{ $k }}" class="{{ $loop->first?'active':'' }}">{{ $l }}</button>@endforeach</div>
  <div class="row g-4 mb-5">@forelse($tagihans as $t)
    <div class="col-lg-6" data-status="{{ $t->status }}"><div class="lms-card">
      <div class="d-flex justify-content-between gap-2"><h4>{{ $t->judul }}</h4><span class="lms-pill {{ $st[$t->status][1] ?? 'info' }}">{{ $st[$t->status][0] ?? ucfirst($t->status) }}</span></div>
      <p class="mb-1"><i class="fa-solid fa-tag me-1"></i>{{ strtoupper($t->jenis) }} &nbsp; <i class="fa-regular fa-calendar me-1"></i>Jatuh tempo {{ $t->jatuh_tempo->format('d M Y') }}</p>
      <h3 class="mt-2 mb-0" style="color:var(--theme)">{{ $rp($t->nominal) }}</h3>
      @if($t->status=='belum')<button type="button" class="theme-btn mt-3 btn-bayar" data-url="{{ route('siswa.pembayaran.bayar', $t) }}" data-judul="{{ $t->judul }}" data-nominal="{{ $rp($t->nominal) }}" data-bs-toggle="modal" data-bs-target="#modalBayar">Bayar Sekarang <i class="fa-solid fa-arrow-right"></i></button>
      @elseif($t->status=='lunas')<a href="{{ route('siswa.pembayaran.kuitansi', $t) }}" class="lms-pill info mt-3"><i class="fa-solid fa-download me-1"></i>Unduh kuitansi</a>@endif
    </div></div>@empty<div class="col-12"><div class="lms-card text-center">Belum ada tagihan.</div></div>@endforelse</div>
  <div class="lms-card"><h3>Riwayat Pembayaran</h3><div class="lms-wrap"><table class="lms-table">
    <thead><tr><th>Tanggal</th><th>Tagihan</th><th>Metode</th><th>Nominal</th><th>Status</th></tr></thead>
    <tbody>@forelse($riwayat as $r)<tr><td>{{ ($r->dibayar_pada ?? $r->created_at)->format('d M Y') }}</td><td>{{ $r->tagihan->judul ?? '-' }}</td><td>{{ $metodeLabel[$r->metode] ?? strtoupper($r->metode) }}</td><td>{{ $rp($r->nominal) }}</td><td><span class="lms-pill {{ $stp[$r->status][1] ?? 'warn' }}">{{ $stp[$r->status][0] ?? ucfirst($r->status) }}</span></td></tr>@empty<tr><td colspan="5" class="text-center">Belum ada riwayat pembayaran.</td></tr>@endforelse</tbody></table></div></div>
</div></section>

<div class="modal fade" id="modalBayar" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><form id="form-bayar" method="POST" action="#" class="modal-content lms-form" enctype="multipart/form-data">@csrf
  <div class="modal-header"><h5 class="modal-title">Bayar: <span id="by-judul"></span></h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
  <div class="modal-body">
    <div class="lms-note mb-3" style="border-color:var(--theme-2);background:#e2ecfb"><b>Total: <span id="by-nominal"></span></b></div>
    <label>Metode pembayaran</label>
    @foreach(['va'=>'Virtual Account','qris'=>'QRIS','manual'=>'Transfer manual (upload bukti)'] as $k=>$l)
    <label class="lms-opt" style="font-weight:400"><input type="radio" name="metode" value="{{ $k }}" class="form-check-input mt-0" {{ $loop->first?'checked':'' }}> {{ $l }}</label>@endforeach
    <div data-metode="va" class="mt-3"><p class="mb-1">Nomor Virtual Account</p><div class="lms-code" style="font-size:24px;letter-spacing:3px">8808 0012 3456 78</div><small>Nomor contoh. Nomor asli dibuat oleh sistem pembayaran.</small></div>
    <div data-metode="qris" class="mt-3 lms-hide text-center"><div class="lms-card" style="display:inline-block;padding:40px 60px">[ Kode QR ]</div><br><small>Kode QR asli dibuat oleh sistem pembayaran.</small></div>
    <div data-metode="manual" class="mt-3 lms-hide"><p class="mb-2">Transfer ke <b>BSI 1234567890</b> a.n. MA Ar-Rahma</p><label>Foto bukti transfer</label><input type="file" name="bukti" class="form-control" accept="image/*,.pdf" data-preview="#prev-bukti"><img id="prev-bukti" class="lms-hide mt-2 rounded" style="max-height:140px" alt="Pratinjau bukti"></div>
  </div>
  <div class="modal-footer"><button type="submit" class="theme-btn">Konfirmasi Pembayaran <i class="fa-solid fa-check"></i></button></div>
</form></div></div>
@endsection
@push('scripts')
<script>
document.querySelectorAll('.btn-bayar').forEach(function(b){b.addEventListener('click',function(){
  document.getElementById('form-bayar').action=b.dataset.url;
  document.getElementById('by-judul').textContent=b.dataset.judul;
  document.getElementById('by-nominal').textContent=b.dataset.nominal;
})});
document.querySelectorAll('input[name=metode]').forEach(function(r){r.addEventListener('change',function(){
  document.querySelectorAll('[data-metode]').forEach(function(e){e.classList.toggle('lms-hide',e.dataset.metode!==r.value)})})});
</script>
@endpush

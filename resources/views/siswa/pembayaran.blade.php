@extends('layouts.siswa.app')
@section('title','Pembayaran')
@section('content')
@php
$rp=fn($n)=>'Rp '.number_format($n,0,',','.');
$st=[
  \App\Models\Tagihan::STATUS_BELUM_DIBAYAR => ['Belum Dibayar','bad'],
  \App\Models\Tagihan::STATUS_LUNAS         => ['Lunas','ok'],
];
$stp=['menunggu'=>['Belum Selesai','warn'],'berhasil'=>['Lunas','ok'],'ditolak'=>['Ditolak','bad']];
$metodeLabel=['va'=>'Virtual Account','qris'=>'QRIS','manual'=>'Transfer Manual'];
@endphp
<section class="section-padding fix lms-bg"><div class="container">
  @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
  @if($errors->any())<div class="alert alert-danger">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif

  <div class="row g-4 mb-4">
    <div class="col-md-4"><div class="lms-card lms-stat"><div class="ico"><i class="fa-solid fa-wallet"></i></div><div><h3>{{ $rp($belum) }}</h3><p>Total belum dibayar</p></div></div></div>
    <div class="col-md-4"><div class="lms-card lms-stat"><div class="ico"><i class="fa-solid fa-circle-check"></i></div><div><h3>{{ $rp($lunas) }}</h3><p>Sudah dibayar (Lunas)</p></div></div></div>
    <div class="col-md-4"><div class="lms-card lms-stat"><div class="ico"><i class="fa-solid fa-calendar-day"></i></div><div><h3>{{ $jatuhTempoTerdekat }}</h3><p>Jatuh tempo terdekat</p></div></div></div>
  </div>
  <div class="lms-tabs">@foreach(['all'=>'Semua','belum_dibayar'=>'Belum Dibayar','lunas'=>'Lunas'] as $k=>$l)<button type="button" data-filter="{{ $k }}" class="{{ $loop->first?'active':'' }}">{{ $l }}</button>@endforeach</div>
  <div class="row g-4 mb-5">@forelse($tagihans as $t)
    @php $pb = $t->pembayaranTerbaru; @endphp
    <div class="col-lg-6" data-status="{{ $t->status }}"><div class="lms-card">
      <div class="d-flex justify-content-between gap-2"><h4>{{ $t->judul }}</h4><span class="lms-pill {{ $st[$t->status][1] ?? 'info' }}">{{ $st[$t->status][0] ?? $t->status_label }}</span></div>
      <p class="mb-1"><i class="fa-solid fa-tag me-1"></i>{{ strtoupper($t->jenis) }} &nbsp; <i class="fa-regular fa-calendar me-1"></i>Jatuh tempo {{ $t->jatuh_tempo->format('d M Y') }}</p>
      <h3 class="mt-2 mb-0" style="color:var(--theme)">{{ $rp($t->nominal) }}</h3>

      @if($t->catatan_admin && $t->status === \App\Models\Tagihan::STATUS_BELUM_DIBAYAR)
        <div class="lms-note mt-3"><b>Catatan Admin:</b> {{ $t->catatan_admin }}</div>
      @endif

      @if($t->status === \App\Models\Tagihan::STATUS_BELUM_DIBAYAR)
        @if($pb && $pb->status !== 'ditolak' && $pb->va_number)
          <div class="lms-note mt-3" style="border-color:var(--theme-2);background:#e2ecfb">
            <b>{{ strtoupper($pb->bank ?? 'VA') }} Virtual Account</b>
            <div class="lms-code mt-1" style="font-size:22px;letter-spacing:2px">{{ $pb->va_number }}</div>
            @if($pb->kadaluarsa_pada)<small class="d-block mt-1">Berlaku hingga {{ $pb->kadaluarsa_pada->format('d M Y H:i') }}</small>@endif
          </div>
        @elseif($pb && $pb->status !== 'ditolak' && $pb->metode === 'qris' && $pb->qrUrl())
          <div class="lms-note mt-3 text-center" style="border-color:var(--theme-2);background:#e2ecfb">
            <b class="d-block mb-2">QRIS Pembayaran</b>
            <img src="{{ $pb->qrUrl() }}" alt="Kode QRIS" class="rounded" style="max-width:200px">
            @if($pb->kadaluarsa_pada)<small class="d-block mt-2">Berlaku hingga {{ $pb->kadaluarsa_pada->format('d M Y H:i') }}</small>@endif
          </div>
        @endif

        <div class="d-flex flex-wrap gap-2 mt-3">
          <button type="button" class="theme-btn btn-bayar" data-url="{{ route('siswa.pembayaran.bayar', $t) }}" data-judul="{{ $t->judul }}" data-nominal="{{ $rp($t->nominal) }}" data-bs-toggle="modal" data-bs-target="#modalBayar">Bayar Sekarang <i class="fa-solid fa-arrow-right"></i></button>
          <button type="button" class="lms-btn-sm" data-bs-toggle="collapse" data-bs-target="#bukti-{{ $t->id }}">Unggah Bukti Bayar</button>
        </div>

        <div class="collapse {{ ($pb && $pb->status !== 'ditolak' && ($pb->va_number || $pb->qrUrl())) ? 'show' : '' }} mt-3" id="bukti-{{ $t->id }}">
          <form method="POST" action="{{ route('siswa.pembayaran.bukti', $t) }}" enctype="multipart/form-data" class="lms-form">
            @csrf
            <label>Unggah bukti pembayaran (JPG/PNG/PDF, maks 5 MB)</label>
            <input type="file" name="bukti" class="form-control mb-2" accept="image/*,.pdf" required>
            <button type="submit" class="theme-btn">Kirim Bukti &amp; Selesaikan <i class="fa-solid fa-upload"></i></button>
          </form>
        </div>
      @endif
    </div></div>@empty<div class="col-12"><div class="lms-card text-center">Belum ada tagihan.</div></div>@endforelse</div>
  <div class="lms-card"><h3>Riwayat Pembayaran</h3><div class="lms-wrap"><table class="lms-table">
    <thead><tr><th>Tanggal</th><th>Tagihan</th><th>Metode / Bank</th><th>Nomor VA</th><th>Nominal</th><th>Status</th></tr></thead>
    <tbody>@forelse($riwayat as $r)<tr><td>{{ ($r->dibayar_pada ?? $r->created_at)->format('d M Y') }}</td><td>{{ $r->tagihan->judul ?? '-' }}</td><td>{{ $r->bank ? strtoupper($r->bank) . ' VA' : ($metodeLabel[$r->metode] ?? strtoupper($r->metode)) }}</td><td>{{ $r->va_number ?? '-' }}</td><td>{{ $rp($r->nominal) }}</td><td><span class="lms-pill {{ $stp[$r->status][1] ?? 'warn' }}">{{ $stp[$r->status][0] ?? ucfirst($r->status) }}</span></td></tr>@empty<tr><td colspan="6" class="text-center">Belum ada riwayat pembayaran.</td></tr>@endforelse</tbody></table></div></div>
</div></section>

<div class="modal fade" id="modalBayar" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><form id="form-bayar" method="POST" action="#" class="modal-content lms-form" enctype="multipart/form-data">@csrf
  <div class="modal-header"><h5 class="modal-title">Bayar: <span id="by-judul"></span></h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
  <div class="modal-body">
    <div class="lms-note mb-3" style="border-color:var(--theme-2);background:#e2ecfb"><b>Total: <span id="by-nominal"></span></b></div>
    <label>Metode pembayaran</label>
    @foreach(['va'=>'Virtual Account (BCA / BNI / BRI)','qris'=>'QRIS'] as $k=>$l)
    <label class="lms-opt" style="font-weight:400"><input type="radio" name="metode" value="{{ $k }}" class="form-check-input mt-0" {{ $loop->first?'checked':'' }}> {{ $l }}</label>@endforeach
    <div data-metode="va" class="mt-3">
      <label>Pilih Bank Virtual Account</label>
      <select name="bank" class="form-select mb-2">
        @foreach(\App\Models\Pembayaran::BANKS as $kodeBank => $namaBank)
          <option value="{{ $kodeBank }}">{{ $namaBank }}</option>
        @endforeach
      </select>
      <small>Nomor Virtual Account akan dibuat otomatis setelah Anda menekan Konfirmasi Pembayaran.</small>
    </div>
    <div data-metode="qris" class="mt-3 lms-hide">
      <small>Kode QRIS akan dibuat otomatis setelah Anda menekan Konfirmasi Pembayaran.</small>
    </div>
    <div class="mt-3">
      <label>Unggah Bukti Bayar <small class="text-muted">(opsional sekarang, bisa diunggah setelah bayar)</small></label>
      <input type="file" name="bukti" class="form-control" accept="image/*,.pdf" data-preview="#prev-bukti">
      <img id="prev-bukti" class="lms-hide mt-2 rounded" style="max-height:140px" alt="Pratinjau bukti">
    </div>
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
var fb=document.getElementById('form-bayar');
if(fb){fb.addEventListener('submit',function(){
  var btn=fb.querySelector('button[type="submit"]');
  if(btn){btn.disabled=true;btn.innerHTML='Memproses... <i class="fa-solid fa-spinner fa-spin"></i>'}
})}
@if(session('success'))
  if(window.LMS&&LMS.toast){LMS.toast({type:'success',title:'Berhasil',message:@json(session('success'))})}
@endif
@if($errors->any())
  if(window.LMS&&LMS.toast){LMS.toast({type:'error',title:'Pembayaran Gagal',message:@json($errors->first())})}
@endif
</script>
@endpush

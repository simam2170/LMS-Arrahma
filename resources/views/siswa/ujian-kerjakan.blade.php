@extends('layouts.siswa.app')
@section('title', $ujian->nama)
@section('content')
<section class="section-padding fix lms-bg"><div class="container" id="cbt"
    data-menit="{{ $ujian->durasi_menit }}"
    data-detik="{{ $sisaDetik }}"
    data-submit-url="{{ route('siswa.ujian.selesai', $ujian) }}"
    data-fullscreen="{{ $ujian->wajib_fullscreen ? 1 : 0 }}"
    data-tab="{{ $ujian->deteksi_pindah_tab ? 1 : 0 }}"
    data-blokir-salin="{{ $ujian->blokir_salin ? 1 : 0 }}"
    data-kunci-auto="{{ $ujian->kunci_otomatis ? 1 : 0 }}">
  <div id="cbt-area" class="row g-4">
    <div class="col-lg-8"><div class="lms-card">
      <div class="d-flex justify-content-between align-items-center mb-3"><h4 class="mb-0" id="q-no"></h4><span class="lms-pill">{{ $ujian->pengampuKelas->mataPelajaran->nama ?? '-' }}</span></div>
      <h4 id="q-text" class="mb-4" style="line-height:1.5"></h4><div id="q-opts"></div>
      <div class="d-flex flex-wrap gap-2 mt-4 justify-content-between">
        <button type="button" id="btn-prev" class="theme-btn"><i class="fa-solid fa-arrow-left"></i> Sebelumnya</button>
        <button type="button" id="btn-flag" class="theme-btn"></button>
        <button type="button" id="btn-next" class="theme-btn">Berikutnya <i class="fa-solid fa-arrow-right"></i></button>
      </div>
    </div></div>
    <div class="col-lg-4"><div class="lms-card">
      <p class="mb-0">Sisa waktu</p><div class="lms-timer mb-3" id="timer">00:00</div>
      <h4>Navigasi Soal</h4><div class="lms-qnav" id="qnav"></div>
      <p class="small mt-3 mb-4">Biru = dijawab Â· Oranye = ragu-ragu</p>
      <button type="button" id="btn-finish" class="theme-btn w-100 justify-content-center">Kumpulkan Jawaban</button>
    </div></div>
  </div>
  <div id="cbt-result" class="lms-hide"><div class="lms-card">
    <div class="text-center mb-4"><p class="mb-0">Nilai kamu</p><div class="lms-timer" style="font-size:64px" id="r-nilai"></div><p id="r-detail"></p>
      <a href="{{ route('siswa.ujian') }}" class="theme-btn">Kembali ke Daftar Ujian</a></div>
    <h4>Pembahasan</h4><div id="r-review"></div>
  </div></div>
  <script type="application/json" id="cbt-data">@json($js)</script>
</div></section>
@endsection

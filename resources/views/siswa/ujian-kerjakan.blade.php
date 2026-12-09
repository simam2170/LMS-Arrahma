@extends('layouts.siswa')
@section('title','Kuis: Fungsi Komposisi')
@section('content')
@php
$soal=[['Jika f(x) = 2x + 1 dan g(x) = x², maka (f∘g)(x) = ...',['2x² + 1','4x² + 1','(2x + 1)²','2x + 1','x² + 2'],0],
['Jika f(x) = x + 3 dan g(x) = 2x, nilai (g∘f)(2) adalah ...',['7','10','13','5','8'],1],
['Invers dari f(x) = 3x − 6 adalah ...',['(x + 6)/3','(x − 6)/3','3x + 6','x/3 − 6','(6 − x)/3'],0],
['Domain fungsi f(x) = √(x − 4) adalah ...',['x ≥ 0','x > 4','x ≥ 4','x ≤ 4','semua bilangan real'],2],
['Jika f(x) = 5x dan (f∘g)(x) = 10x + 5, maka g(x) = ...',['2x + 1','2x + 5','x + 1','10x','5x + 1'],0]];
$js=collect($soal)->map(fn($s)=>['q'=>$s[0],'o'=>$s[1],'k'=>$s[2]]);
@endphp
<section class="section-padding fix lms-bg"><div class="container" id="cbt" data-menit="20">
  <div id="cbt-area" class="row g-4">
    <div class="col-lg-8"><div class="lms-card">
      <div class="d-flex justify-content-between align-items-center mb-3"><h4 class="mb-0" id="q-no"></h4><span class="lms-pill">Matematika</span></div>
      <h4 id="q-text" class="mb-4" style="line-height:1.5"></h4><div id="q-opts"></div>
      <div class="d-flex flex-wrap gap-2 mt-4 justify-content-between">
        <button type="button" id="btn-prev" class="theme-btn"><i class="fa-solid fa-arrow-left"></i> Sebelumnya</button>
        <button type="button" id="btn-flag" class="theme-btn"></button>
        <button type="button" id="btn-next" class="theme-btn">Berikutnya <i class="fa-solid fa-arrow-right"></i></button>
      </div>
    </div></div>
    <div class="col-lg-4"><div class="lms-card">
      <p class="mb-0">Sisa waktu</p><div class="lms-timer mb-3" id="timer">20:00</div>
      <h4>Navigasi Soal</h4><div class="lms-qnav" id="qnav"></div>
      <p class="small mt-3 mb-4">Biru = dijawab · Oranye = ragu-ragu</p>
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

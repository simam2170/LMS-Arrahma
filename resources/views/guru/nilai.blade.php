@extends('layouts.guru')
@section('title','Buku Nilai & Rekap Rapor')
@section('content')
@php $siswa=[['0012345678','Ahmad Fauzi',80,78,85,96],['0012345679','Aisyah Putri',92,94,95,100],['0012345680','Budi Santoso',60,65,70,88],['0012345681','Citra Dewi',72,70,80,92],['0012345682','Dimas Pratama',85,80,76,84],['0012345683','Eka Lestari',68,62,74,98]]; @endphp
<section class="section-padding fix lms-bg"><div class="container">
  <div class="lms-card lms-form mb-4"><h3>Bobot Penilaian</h3><div class="row g-3 align-items-end">
    @foreach(['f'=>['Formatif',20],'s'=>['Sumatif',40],'t'=>['Tugas',25],'h'=>['Kehadiran',15]] as $k=>$b)<div class="col-6 col-md-2"><label>{{ $b[0] }} (%)</label><input type="number" class="form-control w-in" id="w-{{ $k }}" value="{{ $b[1] }}"></div>@endforeach
    <div class="col-6 col-md-2"><label>KKTP</label><input type="number" class="form-control" id="kktp" value="75"></div>
    <div class="col-6 col-md-2"><span id="w-total" class="lms-pill ok">Total 100%</span></div></div></div>
  <div class="lms-card"><div class="d-flex flex-wrap justify-content-between gap-2"><h3>Rekap XI IPA 1 – Matematika</h3><button type="button" id="btn-ekspor" class="theme-btn">Ekspor e-Rapor (CSV) <i class="fa-solid fa-download"></i></button></div>
  <div class="lms-wrap"><table class="lms-table" id="tbl-nilai"><thead><tr><th>NISN</th><th>Nama</th><th>Formatif</th><th>Sumatif</th><th>Tugas</th><th>Kehadiran</th><th>Nilai Akhir</th><th>Tindak Lanjut</th></tr></thead><tbody>
  @foreach($siswa as $s)<tr data-f="{{ $s[2] }}" data-s="{{ $s[3] }}" data-t="{{ $s[4] }}" data-h="{{ $s[5] }}"><td>{{ $s[0] }}</td><td><b>{{ $s[1] }}</b></td><td>{{ $s[2] }}</td><td>{{ $s[3] }}</td><td>{{ $s[4] }}</td><td>{{ $s[5] }}</td><td><b class="akhir">0</b></td><td class="tl"></td></tr>@endforeach</tbody></table></div>
  <p class="small mt-3 mb-0">Remedial: nilai di bawah KKTP. Pengayaan: nilai 90 ke atas. Selain itu: tuntas.</p></div>
</div></section>
@endsection

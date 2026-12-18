@extends('layouts.siswa.app')
@section('title','Transkrip Nilai & Rapor Sementara')
@section('content')
<section class="section-padding fix lms-bg"><div class="container">
  <div class="row g-4 mb-4">
    <div class="col-md-4"><div class="lms-card lms-stat"><div class="ico"><i class="fa-solid fa-chart-line"></i></div><div><h3>{{ number_format($rataRata,1,',','.') }}</h3><p>Rata-rata sementara</p></div></div></div>
    <div class="col-md-4"><div class="lms-card lms-stat"><div class="ico"><i class="fa-solid fa-circle-check"></i></div><div><h3>{{ $tuntas }}/{{ count($nilai) }}</h3><p>Mapel tuntas KKTP</p></div></div></div>
    <div class="col-md-4"><div class="lms-card lms-stat"><div class="ico"><i class="fa-solid fa-bullseye"></i></div><div><h3>{{ $kktpDefault }}</h3><p>Batas KKTP</p></div></div></div>
  </div>
  <div class="lms-card"><h3>Rekap Nilai per Mata Pelajaran</h3><div class="lms-wrap"><table class="lms-table">
    <thead><tr><th>Mata Pelajaran</th><th>Tugas</th><th>Ulangan Harian</th><th>PTS</th><th>PAS</th><th>Nilai Akhir</th><th>KKTP</th><th>Status</th></tr></thead>
    <tbody>
    @forelse($nilai as $r)
      <tr>
        <td><b>{{ $r['mapel'] }}</b></td>
        <td>{{ $r['tugas'] ?? 'â€“' }}</td>
        <td>{{ $r['uh'] ?? 'â€“' }}</td>
        <td>{{ $r['pts'] ?? 'â€“' }}</td>
        <td>{{ $r['pas'] ?? 'â€“' }}</td>
        <td><b>{{ $r['akhir'] }}</b></td>
        <td>{{ $r['kktp'] }}</td>
        <td><span class="lms-pill {{ $r['akhir']>=$r['kktp']?'ok':'bad' }}">{{ $r['akhir']>=$r['kktp']?'Tuntas':'Belum tuntas' }}</span></td>
      </tr>
    @empty
      <tr><td colspan="8" class="text-center">Belum ada data nilai.</td></tr>
    @endforelse
    </tbody></table></div>
    <p class="small mt-3 mb-0">Nilai bersifat sementara dan diperbarui otomatis setiap guru menginput penilaian. Kolom "â€“" berarti belum dilaksanakan.</p></div>
</div></section>
@endsection

@extends('layouts.guru')
@section('title','Koreksi Otomatis & Manual')
@section('content')
@php $mak=[20,20,20]; $siswa=[['Ahmad Fauzi',36,[15,12,0]],['Aisyah Putri',40,[18,16,14]],['Budi Santoso',28,[10,8,0]],['Citra Dewi',32,[0,0,0]]]; @endphp
<section class="section-padding fix lms-bg"><div class="container"><div class="lms-card">
  <div class="d-flex flex-wrap justify-content-between gap-2"><h3>PTS Ganjil – Matematika · XI IPA 1</h3><span class="lms-pill info">Objektif dinilai otomatis (maks 40)</span></div>
  <p>Isi skor esai sesuai bobot tiap soal. Gunakan <b>Tab</b> untuk pindah kolom dengan cepat; total dihitung otomatis.</p>
  <div class="lms-wrap"><table class="lms-table" id="tbl-koreksi"><thead><tr><th>Siswa</th><th>Objektif (auto)</th>@foreach($mak as $i=>$m)<th>Esai {{ $i+1 }} (/{{ $m }})</th>@endforeach<th>Jawaban</th><th>Total</th></tr></thead><tbody>
  @foreach($siswa as $s)<tr><td><b>{{ $s[0] }}</b></td><td class="obj" data-v="{{ $s[1] }}">{{ $s[1] }}</td>
    @foreach($mak as $i=>$m)<td><input type="number" class="form-control sm esai" min="0" max="{{ $m }}" value="{{ $s[2][$i] }}"></td>@endforeach
    <td><details><summary class="lms-pill info" style="cursor:pointer">Lihat</summary><small>Jawaban esai siswa tampil di sini.</small></details></td>
    <td><b class="tot">0</b></td></tr>@endforeach</tbody></table></div>
  <button type="button" class="theme-btn mt-3">Simpan Hasil Koreksi <i class="fa-solid fa-check"></i></button>
</div></div></section>
@endsection

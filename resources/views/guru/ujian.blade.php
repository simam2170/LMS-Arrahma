@extends('layouts.guru')
@section('title','Bank Soal & Pembuat Ujian (CBT)')
@section('content')
@php $soal=[['Jika f(x)=2x+1 dan g(x)=x², (f∘g)(x) = ...','Pilihan ganda','Fungsi komposisi 3.1','mudah'],['Nilai lim x→2 (x²−4)/(x−2) adalah ...','Pilihan ganda','Limit fungsi 3.8','sedang'],['Tentukan invers dari f(x) = (2x+1)/(x−3)','Isian singkat','Fungsi invers 3.2','sedang'],['Jelaskan konsep limit tak hingga dengan contoh','Esai','Limit fungsi 3.8','sulit'],['Buktikan lim x→0 sin x / x = 1','Esai','Limit trigonometri 3.9','sulit']];
$pil=['mudah'=>'ok','sedang'=>'warn','sulit'=>'bad']; @endphp
<section class="section-padding fix lms-bg"><div class="container"><div class="row g-4">
  <div class="col-lg-7"><div class="lms-card"><h3>Bank Soal</h3>
    <div class="lms-tabs">@foreach(['all'=>'Semua','mudah'=>'Mudah','sedang'=>'Sedang','sulit'=>'Sulit'] as $k=>$l)<button type="button" data-filter="{{ $k }}" class="{{ $loop->first?'active':'' }}">{{ $l }}</button>@endforeach</div>
    @foreach($soal as $s)<div class="lms-item" data-status="{{ $s[3] }}"><div><h5>{{ $s[0] }}</h5><small>{{ $s[1] }} · KD {{ $s[2] }}</small></div><span class="lms-pill {{ $pil[$s[3]] }}">{{ ucfirst($s[3]) }}</span></div>@endforeach
    <details class="mt-3 lms-form"><summary class="theme-btn" style="display:inline-block;cursor:pointer">+ Tambah Soal</summary><div class="row g-3 mt-2">
      <div class="col-12"><textarea rows="2" placeholder="Teks soal"></textarea></div>
      <div class="col-md-4"><select><option>Pilihan ganda</option><option>Isian singkat</option><option>Esai</option></select></div>
      <div class="col-md-4"><select><option>Mudah</option><option>Sedang</option><option>Sulit</option></select></div>
      <div class="col-md-4"><input class="form-control" placeholder="Kompetensi dasar"></div>
      <div class="col-12"><button type="button" class="theme-btn">Simpan Soal</button></div></div></details>
  </div></div>
  <div class="col-lg-5"><div class="lms-card lms-form"><h3>Atur Ujian</h3><form>@csrf
    <label>Nama ujian</label><input class="form-control mb-3" value="PTS Ganjil – Matematika">
    <div class="row g-3 mb-3"><div class="col-6"><label>Kelas</label><select><option>XI IPA 1</option><option>XI IPA 2</option></select></div><div class="col-6"><label>Durasi (menit)</label><input type="number" class="form-control" value="90"></div>
      <div class="col-12"><label>Jadwal mulai</label><input type="datetime-local" class="form-control"></div></div>
    <h4>Pengacakan</h4>
    <label class="lms-switch"><input type="checkbox" checked> Acak urutan soal</label>
    <label class="lms-switch"><input type="checkbox" checked> Acak urutan pilihan jawaban</label>
    <h4 class="mt-3">Keamanan (anti-cheat)</h4>
    <label class="lms-switch"><input type="checkbox" checked> Wajib layar penuh</label>
    <label class="lms-switch"><input type="checkbox" checked> Deteksi pindah tab/jendela</label>
    <label class="lms-switch"><input type="checkbox" checked> Blokir salin &amp; tempel</label>
    <label class="lms-switch"><input type="checkbox"> Kunci otomatis setelah 3 pelanggaran</label>
    <button type="button" class="theme-btn mt-3">Terbitkan Ujian <i class="fa-solid fa-paper-plane"></i></button>
  </form></div></div>
</div></div></section>
@endsection

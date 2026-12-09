@extends('layouts.siswa')
@section('title','Dashboard')
@section('content')
@php
$stat=[['Tugas Aktif','5','fa-book-open'],['Kehadiran','96%','fa-user-check'],['Ujian Mendatang','2','fa-file-pen'],['Rata-rata Nilai','84,5','fa-chart-line']];
$jadwal=[
 'Senin'=>[['07.00–08.30','Matematika','Bu Rina','R.201'],['08.30–10.00','Bahasa Arab','Ust. Hasan','R.201'],['10.15–11.45','Fiqih','Ust. Umar','R.201']],
 'Selasa'=>[['07.00–08.30','Fisika','Pak Dedi','Lab IPA'],['08.30–10.00','Bahasa Indonesia','Bu Siti','R.201'],['10.15–11.45','Informatika','Pak Andi','Lab Komputer']],
 'Rabu'=>[['07.00–08.30','Biologi','Bu Laila','Lab IPA'],['08.30–10.00','Bahasa Inggris','Bu Maya','R.201'],['10.15–11.45','Aqidah Akhlak','Ust. Salim','R.201']],
 'Kamis'=>[['07.00–08.30','Kimia','Pak Fajar','Lab IPA'],['08.30–10.00','Matematika','Bu Rina','R.201'],['10.15–11.45','Sejarah','Bu Nur','R.201']],
 'Jumat'=>[['07.00–08.30','Al-Qur\'an Hadis','Ust. Yusuf','R.201'],['08.30–10.00','PJOK','Pak Rudi','Lapangan']],
 'Sabtu'=>[['07.00–09.00','Proyek P5','Tim Guru','Aula'],['09.15–10.45','Bimbingan Konseling','Bu Aisyah','R.201']]];
$todo=[['Latihan Soal Limit Fungsi','Matematika','Besok, 23.59','H-1','bad'],['Laporan Praktikum Kinematika','Fisika','Jumat, 23.59','H-3','warn'],['Proyek P5: Kebun Sekolah','P5','Senin, 23.59','H-6','info'],['Rangkuman Bab 3','Fiqih','Selasa, 23.59','H-7','info']];
$info=[['Libur Maulid Nabi','Kegiatan belajar diliburkan Senin, 15 Desember.','2 jam lalu'],['Jadwal PTS Ganjil','PTS dimulai 14 Desember, cek menu Ujian.','Kemarin'],['Lomba Kaligrafi','Pendaftaran dibuka sampai Jumat di ruang OSIS.','3 hari lalu']];
$hariIni=['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Senin'][now()->dayOfWeekIso-1];
@endphp
<section class="section-padding fix lms-bg"><div class="container">
  <div class="row g-4 mb-4">
    @foreach($stat as $s)<div class="col-md-6 col-xl-3"><div class="lms-card lms-stat"><div class="ico"><i class="fa-solid {{ $s[2] }}"></i></div><div><h3>{{ $s[1] }}</h3><p>{{ $s[0] }}</p></div></div></div>@endforeach
  </div>
  <div class="row g-4">
    <div class="col-lg-8"><div class="lms-card">
      <h3>Jadwal Pelajaran <small class="fs-6 text-muted">Kelas {{ $siswa['kelas'] ?? 'XI IPA 1' }}</small></h3>
      <div class="nav lms-tabs">@foreach($jadwal as $h=>$j)<button type="button" class="nav-link {{ $h==$hariIni?'active':'' }}" data-bs-toggle="tab" data-bs-target="#h-{{ $loop->index }}">{{ $h }}</button>@endforeach</div>
      <div class="tab-content">@foreach($jadwal as $h=>$j)
        <div class="tab-pane fade {{ $h==$hariIni?'show active':'' }}" id="h-{{ $loop->index }}">
          @foreach($j as $r)<div class="lms-item"><div><h5>{{ $r[1] }}</h5><small>{{ $r[2] }} · {{ $r[3] }}</small></div><span class="lms-pill info">{{ $r[0] }}</span></div>@endforeach
        </div>@endforeach</div>
    </div></div>
    <div class="col-lg-4"><div class="lms-card">
      <h3>Tugas Mendekati Tenggat</h3>
      @foreach($todo as $t)<div class="lms-item"><div><h5>{{ $t[0] }}</h5><small>{{ $t[1] }} · {{ $t[2] }}</small></div><span class="lms-pill {{ $t[4] }}">{{ $t[3] }}</span></div>@endforeach
      <a href="{{ route('siswa.tugas') }}" class="theme-btn mt-3">Semua Tugas <i class="fa-solid fa-arrow-right"></i></a>
    </div></div>
    <div class="col-12"><div class="lms-card">
      <h3>Pengumuman Sekolah</h3>
      @foreach($info as $a)<div class="lms-item"><div><h5>{{ $a[0] }}</h5><small>{{ $a[1] }}</small></div><span class="lms-pill">{{ $a[2] }}</span></div>@endforeach
    </div></div>
  </div>
</div></section>
@endsection

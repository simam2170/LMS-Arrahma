@extends('layouts.siswa')
@section('title','Modul & Bahan Ajar')
@section('content')
@php
$ico=['PDF'=>'fa-file-pdf','Video'=>'fa-circle-play','Slide'=>'fa-file-powerpoint'];
$materi=['Matematika'=>['Bab 1 – Fungsi'=>[['PDF','Modul Fungsi Komposisi',1],['Video','Pembahasan Fungsi Invers',1],['Slide','Ringkasan Bab 1',0]],'Bab 2 – Limit'=>[['PDF','Modul Limit Fungsi',0],['Video','Limit Tak Hingga',0],['Slide','Latihan Soal',0]]],
 'Fisika'=>['Bab 1 – Kinematika'=>[['PDF','Modul Gerak Lurus',1],['Video','Gerak Parabola',0],['Slide','Ringkasan Kinematika',0]],'Bab 2 – Dinamika'=>[['PDF','Hukum Newton',0],['Slide','Gaya Gesek',0]]],
 'Fiqih'=>['Bab 1 – Thaharah'=>[['PDF','Modul Thaharah',1],['Video','Praktik Wudhu',1]],'Bab 2 – Shalat'=>[['PDF','Syarat dan Rukun',0],['Slide','Shalat Jamak Qashar',0]]]];
@endphp
<section class="section-padding fix lms-bg"><div class="container">
  <div class="nav lms-tabs">@foreach($materi as $m=>$b)<button type="button" class="nav-link {{ $loop->first?'active':'' }}" data-bs-toggle="tab" data-bs-target="#m-{{ $loop->index }}">{{ $m }}</button>@endforeach</div>
  <div class="tab-content">@foreach($materi as $m=>$babs)
  <div class="tab-pane fade {{ $loop->first?'show active':'' }}" id="m-{{ $loop->index }}">
    <div class="lms-card mb-4" data-mat-progress="{{ $m }}"><div class="d-flex justify-content-between mb-2"><h4 class="mb-0">Progres {{ $m }}</h4><b class="pct">0%</b></div><div class="progress"><div class="progress-bar" style="width:0"></div></div></div>
    <div class="accordion" id="acc-{{ $loop->index }}">@foreach($babs as $bab=>$items)
      <div class="accordion-item mb-3 border rounded"><h2 class="accordion-header"><button class="accordion-button {{ $loop->first?'':'collapsed' }}" type="button" data-bs-toggle="collapse" data-bs-target="#c-{{ $loop->parent->index }}-{{ $loop->index }}">{{ $bab }}</button></h2>
        <div id="c-{{ $loop->parent->index }}-{{ $loop->index }}" class="accordion-collapse collapse {{ $loop->first?'show':'' }}" data-bs-parent="#acc-{{ $loop->parent->index }}"><div class="accordion-body">
          @foreach($items as $it)<div class="lms-mat"><div class="ico"><i class="fa-solid {{ $ico[$it[0]] }}"></i></div>
            <div class="grow"><b>{{ $it[1] }}</b><br><small>{{ $it[0] }}</small></div>
            <a href="#" class="lms-pill info">{{ $it[0]=='Video'?'Tonton':'Unduh' }}</a>
            <label class="ms-2"><input type="checkbox" class="mat-check form-check-input" data-mapel="{{ $m }}" {{ $it[2]?'checked':'' }}> Selesai</label></div>@endforeach
        </div></div></div>@endforeach</div>
  </div>@endforeach</div>
</div></section>
@endsection

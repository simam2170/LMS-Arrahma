@extends('layouts.siswa.app')
@section('title','Tugas')
@section('content')
<section class="section-padding fix lms-bg"><div class="container">
  @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
  @if($errors->any())<div class="alert alert-danger">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif

  @forelse($tugas as $t)
    @php $k = $kiriman->get($t->id); @endphp
    <div class="lms-card lms-form mb-4">
      <div class="d-flex justify-content-between flex-wrap gap-2">
        <div>
          <h4 class="mb-1">{{ $t->judul }}</h4>
          <small>{{ $t->pengampuKelas->mataPelajaran->nama }} Â· Tenggat {{ $t->tenggat->format('d/m/Y H:i') }}</small>
        </div>
        <div>
          @if($k && $k->status === 'dinilai')<span class="lms-pill ok">Nilai {{ $k->nilai }}</span>
          @elseif($k)<span class="lms-pill info">Menunggu dinilai</span>
          @elseif($t->tenggat->isPast())<span class="lms-pill bad">Lewat tenggat</span>
          @else<span class="lms-pill warn">Belum dikumpulkan</span>@endif
        </div>
      </div>

      @if($t->deskripsi)<p class="mt-2" style="white-space:pre-line">{{ $t->deskripsi }}</p>@endif
      @if($t->rubrikTugas->isNotEmpty())
        <p class="mb-2"><b>Penilaian:</b> {{ $t->rubrikTugas->map(fn ($r) => "{$r->kriteria} ({$r->bobot})")->join(', ') }}</p>
      @endif

      @if($k)
        <p class="mb-2">
          Terkirim {{ $k->dikumpulkan_pada->format('d/m/Y H:i') }} (versi {{ $k->versi }})
          @if($k->berkas) Â· <a href="{{ route('siswa.tugas.berkas', $k) }}">Unduh berkas saya</a>@endif
          @if($k->tautan) Â· <a href="{{ $k->tautan }}" target="_blank" rel="noopener noreferrer">Tautan saya</a>@endif
        </p>
        @if($k->umpan_balik)<div class="lms-note mb-2"><b>Umpan balik guru:</b> {{ $k->umpan_balik }}</div>@endif
      @endif

      @if(! $k || $k->status !== 'dinilai')
        <button type="button" class="lms-btn-sm" data-bs-toggle="collapse" data-bs-target="#kirim-{{ $t->id }}">{{ $k ? 'Kirim ulang' : 'Kumpulkan' }}</button>
        <div class="collapse mt-3" id="kirim-{{ $t->id }}">
          <form method="POST" action="{{ route('siswa.tugas.kumpul', $t) }}" enctype="multipart/form-data" class="row g-3">
            @csrf
            <div class="col-12"><label>Berkas (maks 20 MB)</label><input type="file" class="form-control" name="berkas" accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.jpg,.jpeg,.png,.zip"></div>
            <div class="col-12"><label>Tautan (opsional)</label><input type="url" class="form-control" name="tautan" placeholder="https://..."></div>
            <div class="col-12"><label>Kode program (opsional)</label><textarea class="form-control" name="kode" rows="3"></textarea></div>
            <div class="col-12"><label>Catatan (opsional)</label><textarea class="form-control" name="catatan" rows="2"></textarea></div>
            <div class="col-12"><button class="theme-btn" type="submit">Kirim Tugas <i class="fa-solid fa-paper-plane"></i></button></div>
          </form>
        </div>
      @endif
    </div>
  @empty
    <div class="lms-card text-center">Belum ada tugas untuk kelas kamu.</div>
  @endforelse
</div></section>
@endsection
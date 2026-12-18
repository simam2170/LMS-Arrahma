@extends('layouts.siswa.app')
@section('title','Modul & Bahan Ajar')
@section('content')
@php $ico = ['pdf' => 'fa-file-pdf', 'video' => 'fa-circle-play', 'slide' => 'fa-file-powerpoint', 'tautan' => 'fa-link']; @endphp

<section class="section-padding fix lms-bg"><div class="container">
  @if($grup->isEmpty())
    <div class="lms-card text-center">Belum ada materi untuk kelas kamu.</div>
  @else
  <div class="nav lms-tabs">
    @foreach($grup as $mapel => $babs)
      <button type="button" class="nav-link {{ $loop->first ? 'active' : '' }}" data-bs-toggle="tab" data-bs-target="#m-{{ $loop->index }}">{{ $mapel }}</button>
    @endforeach
  </div>

  <div class="tab-content">
  @foreach($grup as $mapel => $babs)
    @php
      $ids    = $babs->flatten(1)->pluck('id');
      $persen = $ids->count() ? round($ids->intersect($selesai)->count() / $ids->count() * 100) : 0;
    @endphp
    <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}" id="m-{{ $loop->index }}">
      <div class="lms-card mb-4">
        <div class="d-flex justify-content-between mb-2">
          <h4 class="mb-0">Progres {{ $mapel }}</h4><b class="persen">{{ $persen }}%</b>
        </div>
        <div class="progress"><div class="progress-bar" style="width:{{ $persen }}%"></div></div>
      </div>

      <div class="accordion" id="acc-{{ $loop->index }}">
      @foreach($babs as $bab => $items)
        <div class="accordion-item mb-3 border rounded">
          <h2 class="accordion-header">
            <button class="accordion-button {{ $loop->first ? '' : 'collapsed' }}" type="button" data-bs-toggle="collapse" data-bs-target="#c-{{ $loop->parent->index }}-{{ $loop->index }}">{{ $bab }}</button>
          </h2>
          <div id="c-{{ $loop->parent->index }}-{{ $loop->index }}" class="accordion-collapse collapse {{ $loop->first ? 'show' : '' }}" data-bs-parent="#acc-{{ $loop->parent->index }}">
            <div class="accordion-body">
            @foreach($items as $m)
              <div class="lms-mat">
                <div class="ico"><i class="fa-solid {{ $ico[$m->jenis] ?? 'fa-file' }}"></i></div>
                <div class="grow"><b>{{ $m->judul }}</b><br><small>{{ $m->jenis === 'pdf' ? 'PDF' : ucfirst($m->jenis) }}</small></div>

                @if($m->berkas)
                  <a href="{{ route('siswa.materi.berkas', $m) }}" class="lms-pill info" @if($m->jenis !== 'slide') target="_blank" @endif>
                    {{ $m->jenis === 'video' ? 'Tonton' : ($m->jenis === 'slide' ? 'Unduh' : 'Buka') }}
                  </a>
                @endif
                @if($m->tautan)
                  <a href="{{ $m->tautan }}" class="lms-pill info" target="_blank" rel="noopener noreferrer">
                    {{ $m->jenis === 'video' ? 'Tonton' : 'Buka tautan' }}
                  </a>
                @endif

                <label class="ms-2">
                  <input type="checkbox" class="form-check-input cek-materi" data-url="{{ route('siswa.materi.selesai', $m) }}" @checked(in_array($m->id, $selesai))> Selesai
                </label>
              </div>
            @endforeach
            </div>
          </div>
        </div>
      @endforeach
      </div>
    </div>
  @endforeach
  </div>
  @endif
</div></section>

<script>
document.querySelectorAll('.cek-materi').forEach(function (cek) {
  cek.addEventListener('change', async function () {
    const pane = cek.closest('.tab-pane');

    function hitung() {
      const semua  = pane.querySelectorAll('.cek-materi');
      const sudah  = pane.querySelectorAll('.cek-materi:checked');
      const persen = Math.round(sudah.length / semua.length * 100) + '%';
      pane.querySelector('.persen').textContent = persen;
      pane.querySelector('.progress-bar').style.width = persen;
    }

    cek.disabled = true;
    hitung();

    try {
      const res = await fetch(cek.dataset.url, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ selesai: cek.checked })
      });
      if (!res.ok) throw new Error(res.status);
    } catch (e) {
      cek.checked = !cek.checked; // kembalikan jika gagal disimpan
      hitung();
      alert('Gagal menyimpan. Muat ulang halaman lalu coba lagi.');
    } finally {
      cek.disabled = false;
    }
  });
});
</script>
@endsection
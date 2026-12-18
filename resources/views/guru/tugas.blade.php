@extends('layouts.guru.app')
@section('title','Pembuatan & Penilaian Tugas')
@section('content')
@php
  $jenisTugas = ['individu' => 'Individu', 'kelompok' => 'Kelompok', 'p5' => 'Proyek P5'];
  $rubrikAwal = old('rubrik', [['kriteria' => 'Ketepatan konsep', 'bobot' => 40], ['kriteria' => 'Analisis data', 'bobot' => 40], ['kriteria' => 'Kerapian', 'bobot' => 20]]);
  $nama = fn ($s) => $s->nama ?? $s->user?->name ?? 'Siswa #' . $s->id;
@endphp
<section class="section-padding fix lms-bg"><div class="container">
  @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
  @if($errors->any())<div class="alert alert-danger">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif

  <div class="row g-4">
    <div class="col-lg-5"><div class="lms-card lms-form"><h3>Buat Tugas</h3>
      <form method="POST" action="{{ route('guru.tugas.store') }}">
        @csrf
        <div class="row g-3">
          <div class="col-12"><label>Judul</label><input class="form-control" name="judul" value="{{ old('judul') }}" required></div>
          <div class="col-md-7"><label>Kelas</label>
            <select name="pengampu_kelas_id">
              <option value="">Pilih kelas</option>
              @foreach($pengampu as $p)
                <option value="{{ $p->id }}" @selected(old('pengampu_kelas_id') == $p->id)>{{ $p->kelas->nama }} Â· {{ $p->mataPelajaran->nama }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-md-5"><label>Jenis</label>
            <select name="jenis">
              @foreach($jenisTugas as $v => $l)<option value="{{ $v }}" @selected(old('jenis') === $v)>{{ $l }}</option>@endforeach
            </select>
          </div>
          <div class="col-12"><label>Petunjuk (opsional)</label><textarea class="form-control" name="deskripsi" rows="3">{{ old('deskripsi') }}</textarea></div>
          <div class="col-12"><label>Tenggat</label><input type="datetime-local" class="form-control" name="tenggat" value="{{ old('tenggat') }}" required></div>
          <div class="col-12"><label>Rubrik penilaian (total bobot 100)</label>
            <div id="rubrik-list">
              @foreach($rubrikAwal as $i => $r)
                <div class="d-flex gap-2 mb-2">
                  <input class="form-control" name="rubrik[{{ $i }}][kriteria]" value="{{ $r['kriteria'] ?? '' }}" placeholder="Kriteria">
                  <input type="number" class="form-control sm" name="rubrik[{{ $i }}][bobot]" value="{{ $r['bobot'] ?? '' }}" min="1" max="100">
                  <button type="button" class="btn btn-sm btn-outline-danger hapus-rubrik">&times;</button>
                </div>
              @endforeach
            </div>
            <button type="button" id="tambah-rubrik" class="lms-btn-sm">+ Tambah kriteria</button>
          </div>
          <div class="col-12"><button class="theme-btn" type="submit">Terbitkan Tugas <i class="fa-solid fa-paper-plane"></i></button></div>
        </div>
      </form>
    </div></div>

    <div class="col-lg-7">
      <div class="lms-card mb-4"><h3>Daftar Tugas</h3><div class="lms-wrap"><table class="lms-table">
        <thead><tr><th>Judul</th><th>Kelas</th><th>Tenggat</th><th>Terkumpul</th><th>Aksi</th></tr></thead>
        <tbody>
        @forelse($tugas as $t)
          <tr>
            <td><a href="{{ route('guru.tugas', ['tugas' => $t->id]) }}"><b>{{ $t->judul }}</b></a><br><small>{{ $jenisTugas[$t->jenis] ?? $t->jenis }}</small></td>
            <td>{{ $t->pengampuKelas->kelas->nama }}</td>
            <td>{{ $t->tenggat->format('d/m H:i') }}</td>
            <td>{{ $t->pengumpulanTugas->unique('siswa_id')->count() }}</td>
            <td><div class="d-flex gap-1">
              <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-toggle="collapse" data-bs-target="#ubah-{{ $t->id }}">Ubah</button>
              <form method="POST" action="{{ route('guru.tugas.destroy', $t) }}" onsubmit="return confirm('Hapus tugas ini?')">
                @csrf @method('DELETE')
                <button class="btn btn-sm btn-outline-danger">Hapus</button>
              </form>
            </div></td>
          </tr>
          <tr class="collapse" id="ubah-{{ $t->id }}"><td colspan="5">
            <form method="POST" action="{{ route('guru.tugas.update', $t) }}" class="row g-2">
              @csrf @method('PUT')
              <div class="col-12"><input class="form-control" name="judul" value="{{ $t->judul }}" required></div>
              <div class="col-md-7"><select class="form-select" name="pengampu_kelas_id">
                @foreach($pengampu as $p)<option value="{{ $p->id }}" @selected($t->pengampu_kelas_id == $p->id)>{{ $p->kelas->nama }} Â· {{ $p->mataPelajaran->nama }}</option>@endforeach
              </select></div>
              <div class="col-md-5"><select class="form-select" name="jenis">
                @foreach($jenisTugas as $v => $l)<option value="{{ $v }}" @selected($t->jenis === $v)>{{ $l }}</option>@endforeach
              </select></div>
              <div class="col-12"><textarea class="form-control" name="deskripsi" rows="2">{{ $t->deskripsi }}</textarea></div>
              <div class="col-md-8"><input type="datetime-local" class="form-control" name="tenggat" value="{{ $t->tenggat->format('Y-m-d\TH:i') }}" required></div>
              <div class="col-md-4"><button class="btn btn-primary w-100">Simpan</button></div>
            </form>
          </td></tr>
        @empty
          <tr><td colspan="5" class="text-center">Belum ada tugas.</td></tr>
        @endforelse
        </tbody>
      </table></div></div>

      @if($aktif)
      <div class="lms-card"><h3>Pengumpulan: {{ $aktif->judul }} <small class="fs-6 text-muted">{{ $aktif->pengampuKelas->kelas->nama }}</small></h3>
        <div class="lms-wrap"><table class="lms-table">
          <thead><tr><th>Siswa</th><th>Waktu</th><th>Status</th><th></th></tr></thead>
          <tbody>
          @foreach($siswas as $s)
            @php $k = $kiriman->get($s->id); @endphp
            <tr>
              <td><b>{{ $nama($s) }}</b></td>
              <td>
                @if($k)
                  {{ $k->dikumpulkan_pada->format('d/m H:i') }}
                  @if($k->dikumpulkan_pada->gt($aktif->tenggat))<br><small class="text-danger">Terlambat</small>@endif
                @else - @endif
              </td>
              <td>
                @if(! $k)<span class="lms-pill bad">Belum</span>
                @elseif($k->status === 'dinilai')<span class="lms-pill ok">Dinilai {{ $k->nilai }}</span>
                @else<span class="lms-pill warn">Menunggu</span>@endif
              </td>
              <td>@if($k)<button type="button" class="lms-btn-sm" data-bs-toggle="modal" data-bs-target="#nilai-{{ $k->id }}">Nilai</button>@endif</td>
            </tr>
          @endforeach
          </tbody>
        </table></div>
      </div>
      @endif
    </div>
  </div>
</div></section>

@if($aktif)
  @foreach($siswas as $s)
    @continue(! $kiriman->has($s->id))
    @php $k = $kiriman->get($s->id); @endphp
    <div class="modal fade" id="nilai-{{ $k->id }}" tabindex="-1"><div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
      <form class="modal-content lms-form form-nilai" method="POST" action="{{ route('guru.tugas.nilai', $k) }}">
        @csrf @method('PUT')
        <div class="modal-header"><h5 class="modal-title">Nilai: {{ $nama($s) }}</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body" style="max-height:65vh; overflow-y:auto">
          @if($k->berkas)<p><a href="{{ route('guru.tugas.berkas', $k) }}" class="lms-pill info">Unduh berkas siswa</a></p>@endif
          @if($k->tautan)<p><a href="{{ $k->tautan }}" target="_blank" rel="noopener noreferrer">{{ $k->tautan }}</a></p>@endif
          @if($k->kode)<pre class="bg-light p-2">{{ $k->kode }}</pre>@endif
          @if($k->catatan)<p><b>Catatan siswa:</b> {{ $k->catatan }}</p>@endif

          @forelse($aktif->rubrikTugas as $r)
            <div class="d-flex justify-content-between align-items-center mb-2">
              <span>{{ $r->kriteria }} (maks {{ $r->bobot }})</span>
              <input type="number" class="form-control sm skor" name="skor[{{ $r->id }}]" min="0" max="{{ $r->bobot }}" data-max="{{ $r->bobot }}"
                     value="{{ $k->penilaianRubrik->firstWhere('rubrik_tugas_id', $r->id)?->skor ?? 0 }}" required>
            </div>
          @empty
            <label>Nilai (0-100)</label><input type="number" class="form-control" name="nilai" min="0" max="100" value="{{ $k->nilai }}" required>
          @endforelse
          @if($aktif->rubrikTugas->isNotEmpty())<div class="lms-note"><b>Nilai akhir: <span class="total">{{ $k->nilai ?? 0 }}</span></b></div>@endif

          <label class="mt-3">Umpan balik</label>
          <textarea class="form-control" name="umpan_balik" rows="3">{{ $k->umpan_balik }}</textarea>
        </div>
        <div class="modal-footer"><button type="submit" class="theme-btn">Simpan Nilai</button></div>
      </form>
    </div></div>
  @endforeach
@endif

<script>
(function () {
  const list = document.getElementById('rubrik-list');
  let nomor = Date.now();

  document.getElementById('tambah-rubrik').addEventListener('click', function () {
    nomor++;
    list.insertAdjacentHTML('beforeend',
      `<div class="d-flex gap-2 mb-2">
        <input class="form-control" name="rubrik[${nomor}][kriteria]" placeholder="Kriteria">
        <input type="number" class="form-control sm" name="rubrik[${nomor}][bobot]" min="1" max="100">
        <button type="button" class="btn btn-sm btn-outline-danger hapus-rubrik">&times;</button>
      </div>`);
  });

  list.addEventListener('click', e => {
    if (e.target.classList.contains('hapus-rubrik')) e.target.parentElement.remove();
  });

  document.querySelectorAll('.form-nilai').forEach(form => {
    form.addEventListener('input', () => {
      const skor = [...form.querySelectorAll('.skor')];
      if (!skor.length) return;
      const total = skor.reduce((a, i) => a + Number(i.value), 0);
      const maks  = skor.reduce((a, i) => a + Number(i.dataset.max), 0);
      form.querySelector('.total').textContent = Math.round(total / maks * 100);
    });
  });
})();
</script>
@endsection
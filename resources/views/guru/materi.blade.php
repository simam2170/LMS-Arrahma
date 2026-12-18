@extends('layouts.guru.app')
@section('title','Manajemen Modul & Bahan Ajar')
@section('content')
<section class="section-padding fix lms-bg"><div class="container">

  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif
  @if($errors->any())
    <div class="alert alert-danger">
      <ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    </div>
  @endif

  <div class="row g-4">
    <div class="col-lg-5"><div class="lms-card lms-form"><h3>Unggah Materi</h3>
      @if($pengampu->isEmpty())
        <p class="mb-0">Anda belum memiliki kelas ajar. Hubungi admin sekolah.</p>
      @else
      <form id="form-materi" method="POST" action="{{ route('guru.materi.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="row g-3">
          <div class="col-12">
            <label for="judul">Judul</label>
            <input id="judul" class="form-control" name="judul" value="{{ old('judul') }}" maxlength="150" required>
          </div>

          <div class="col-md-8">
            <label for="pengampu">Kelas &amp; Mata Pelajaran</label>
            <select id="pengampu" name="pengampu_kelas_id">
              <option value="">Pilih kelas</option>
              @foreach($pengampu as $p)
                <option value="{{ $p->id }}" data-mapel="{{ $p->mata_pelajaran_id }}" @selected(old('pengampu_kelas_id') == $p->id)>
                  {{ $p->kelas->nama }} Â· {{ $p->mataPelajaran->nama }}
                </option>
              @endforeach
            </select>
          </div>
          <div class="col-md-4">
            <label for="jenis">Jenis</label>
            <select id="jenis" name="jenis">
              @foreach(['pdf' => 'PDF', 'video' => 'Video', 'slide' => 'Slide', 'tautan' => 'Tautan'] as $value => $label)
                <option value="{{ $value }}" @selected(old('jenis', 'pdf') === $value)>{{ $label }}</option>
              @endforeach
            </select>
          </div>

          <div class="col-md-4">
            <label for="bab">Bab</label>
            <input id="bab" class="form-control" name="bab" value="{{ old('bab') }}" maxlength="100" placeholder="Bab 4" required>
          </div>
          <div class="col-md-8">
            <label for="tp">Tujuan Pembelajaran (opsional)</label>
            <select id="tp" name="tujuan_pembelajaran_id">
              <option value="">Tanpa TP</option>
            </select>
          </div>

          <div class="col-12" id="grup-berkas">
            <label for="berkas">Berkas <small id="info-berkas"></small></label>
            <input id="berkas" type="file" class="form-control" name="berkas">
            <small class="text-danger d-none" id="berkas-besar">Ukuran berkas maksimal 50 MB.</small>
          </div>
          <div class="col-12" id="grup-tautan">
            <label for="tautan">Tautan <small id="info-tautan"></small></label>
            <input id="tautan" type="url" class="form-control" name="tautan" value="{{ old('tautan') }}" maxlength="500" placeholder="https://...">
          </div>

          <div class="col-12">
            <label for="rilis">Jadwal rilis (opsional)</label>
            <input id="rilis" type="datetime-local" class="form-control" name="rilis_pada" value="{{ old('rilis_pada') }}">
            <small>Kosongkan agar langsung tampil saat diterbitkan.</small>
          </div>

          <div class="col-12 d-flex flex-wrap gap-2">
            <button class="btn btn-outline-secondary" type="submit" name="status" value="draf">Simpan Draf</button>
            <button class="theme-btn" type="submit" name="status" value="terbit">Terbitkan <i class="fa-solid fa-upload"></i></button>
          </div>
        </div>
      </form>
      @endif
    </div></div>

    <div class="col-lg-7"><div class="lms-card"><h3>Daftar Materi</h3><div class="lms-wrap"><table class="lms-table">
      <thead><tr><th>Judul</th><th>Jenis</th><th>Kelas</th><th>Bab Â· TP Â· ATP</th><th>Status</th><th>Aksi</th></tr></thead>
      <tbody>
      @forelse($materi as $m)
        @php
          [$labelStatus, $warna] = $m->statusInfo();
          $tp = $m->tujuanPembelajaran;
        @endphp
        <tr>
          <td><b>{{ $m->judul }}</b></td>
          <td>{{ $m->jenis === 'pdf' ? 'PDF' : ucfirst($m->jenis) }}</td>
          <td>{{ $m->pengampuKelas->kelas->nama }}<br><small>{{ $m->pengampuKelas->mataPelajaran->nama }}</small></td>
          <td>{{ $m->bab }}@if($tp) Â· {{ $tp->kode }} Â· ATP {{ $tp->urutan_atp }}@endif</td>
          <td><span class="lms-pill {{ $warna }}">{{ $labelStatus }}</span></td>
          <td>
            <div class="d-flex flex-wrap gap-1">
              @if($m->berkas)
                <a class="btn btn-sm btn-outline-primary" href="{{ route('guru.materi.berkas', $m) }}"
                   @if($m->jenis !== 'slide') target="_blank" @endif>
                  {{ $m->jenis === 'slide' ? 'Unduh' : 'Lihat' }}
                </a>
              @endif
              @if($m->tautan)
                <a class="btn btn-sm btn-outline-primary" href="{{ $m->tautan }}" target="_blank" rel="noopener noreferrer">Buka tautan</a>
              @endif

              <form method="POST" action="{{ route('guru.materi.status', $m) }}">
                @csrf
                @method('PATCH')
                <button class="btn btn-sm btn-outline-secondary" type="submit" name="status" value="{{ $m->status === 'draf' ? 'terbit' : 'draf' }}">
                  {{ $m->status === 'draf' ? 'Terbitkan' : 'Jadikan draf' }}
                </button>
              </form>

              <form method="POST" action="{{ route('guru.materi.destroy', $m) }}" data-judul="{{ $m->judul }}"
                    onsubmit="return confirm('Hapus materi &quot;' + this.dataset.judul + '&quot;?')">
                @csrf
                @method('DELETE')
                <button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button>
              </form>
            </div>
          </td>
        </tr>
      @empty
        <tr><td colspan="6" class="text-center">Belum ada materi.</td></tr>
      @endforelse
      </tbody>
    </table></div></div></div>
  </div>
</div></section>

<script>
window.addEventListener('load', function () {
  const form = document.getElementById('form-materi');
  if (!form) return;

  const tpPerMapel = @json($tpPerMapel);
  const tpLama     = @json(old('tujuan_pembelajaran_id'));
  const el = id => document.getElementById(id);

  // Plugin nice-select (jika dipakai tema) perlu diberi tahu saat opsi berubah
  function segarkan(select) {
    if (window.jQuery && jQuery.fn.niceSelect) jQuery(select).niceSelect('update');
  }
  // Event dari nice-select hanya tertangkap lewat jQuery
  function saatBerubah(node, fn) {
    if (window.jQuery) jQuery(node).on('change', fn);
    else node.addEventListener('change', fn);
  }

  function isiTp(terpilih) {
    const mapel = el('pengampu').selectedOptions[0]?.dataset.mapel;
    el('tp').length = 1; // sisakan "Tanpa TP"
    (tpPerMapel[mapel] || []).forEach(t => {
      const dipilih = String(t.id) === String(terpilih);
      el('tp').add(new Option(t.label, t.id, dipilih, dipilih));
    });
    segarkan(el('tp'));
  }

  function aturJenis() {
    const jenis = el('jenis').value;
    const pakaiBerkas = jenis !== 'tautan';
    const pakaiTautan = jenis === 'tautan' || jenis === 'video';

    // input yang disabled tidak ikut terkirim
    el('grup-berkas').classList.toggle('d-none', !pakaiBerkas);
    el('berkas').disabled = !pakaiBerkas;
    el('grup-tautan').classList.toggle('d-none', !pakaiTautan);
    el('tautan').disabled = !pakaiTautan;

    el('berkas').required = jenis === 'pdf' || jenis === 'slide';
    el('tautan').required = jenis === 'tautan';
    el('berkas').accept = { pdf: '.pdf', slide: '.pdf,.ppt,.pptx', video: '.mp4,.webm,.mov' }[jenis] || '';
    el('info-berkas').textContent = { pdf: '(PDF, maks. 50 MB)', slide: '(PDF/PPT/PPTX, maks. 50 MB)', video: '(MP4/WEBM/MOV, maks. 50 MB)' }[jenis] || '';
    el('info-tautan').textContent = jenis === 'video' ? '(isi jika tidak mengunggah berkas)' : '';
    cekUkuran();
  }

  function cekUkuran() {
    const file = el('berkas').files[0];
    const besar = !el('berkas').disabled && !!file && file.size > 50 * 1024 * 1024;
    el('berkas').setCustomValidity(besar ? 'Ukuran berkas maksimal 50 MB.' : '');
    el('berkas-besar').classList.toggle('d-none', !besar);
  }

  saatBerubah(el('pengampu'), () => isiTp(''));
  saatBerubah(el('jenis'), aturJenis);
  el('berkas').addEventListener('change', cekUkuran);

  isiTp(tpLama);
  aturJenis();
});
</script>
@endsection
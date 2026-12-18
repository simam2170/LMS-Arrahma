@extends('layouts.guru.app')
@section('title','Bank Soal & Pembuat Ujian (CBT)')
@section('content')
@php
  $pil = ['mudah' => 'ok', 'sedang' => 'warn', 'sulit' => 'bad'];
  $jenisLabel = ['pilihan_ganda' => 'Pilihan ganda', 'isian' => 'Isian singkat', 'esai' => 'Esai'];
@endphp
<section class="section-padding fix lms-bg"><div class="container">
  @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
  @if($errors->any())<div class="alert alert-danger">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif

  <div class="row g-4">
  <div class="col-lg-7"><div class="lms-card"><h3>Bank Soal</h3>
    <div class="lms-tabs">@foreach(['all'=>'Semua','mudah'=>'Mudah','sedang'=>'Sedang','sulit'=>'Sulit'] as $k=>$l)<button type="button" data-filter="{{ $k }}" class="{{ $loop->first?'active':'' }}">{{ $l }}</button>@endforeach</div>
    @forelse($soal as $s)
      <div class="lms-item" data-status="{{ $s->kesulitan }}">
        <div><h5>{{ $s->pertanyaan }}</h5><small>{{ $s->mataPelajaran->nama ?? '-' }} Â· {{ $jenisLabel[$s->jenis] ?? $s->jenis }}@if($s->kompetensi_dasar) Â· KD {{ $s->kompetensi_dasar }}@endif Â· Bobot {{ $s->bobot }}</small></div>
        <div class="d-flex align-items-center gap-2">
          <span class="lms-pill {{ $pil[$s->kesulitan] ?? 'info' }}">{{ ucfirst($s->kesulitan) }}</span>
          <form method="POST" action="{{ route('guru.ujian.soal.destroy', $s) }}" onsubmit="return confirm('Hapus soal ini?')">
            @csrf @method('DELETE')
            <button type="submit" class="lms-btn-sm no">Hapus</button>
          </form>
        </div>
      </div>
    @empty
      <p class="text-muted mb-0">Belum ada soal di bank soal.</p>
    @endforelse

    <details class="mt-3 lms-form"><summary class="theme-btn" style="display:inline-block;cursor:pointer">+ Tambah Soal</summary>
      <form method="POST" action="{{ route('guru.ujian.soal.store') }}" class="row g-3 mt-2">
        @csrf
        <div class="col-md-6">
          <label>Mata Pelajaran</label>
          <select name="mata_pelajaran_id" required>
            @foreach($mapels as $m)<option value="{{ $m->id }}" @selected(old('mata_pelajaran_id') == $m->id)>{{ $m->nama }}</option>@endforeach
          </select>
        </div>
        <div class="col-md-6">
          <label>Bobot Nilai</label>
          <input type="number" name="bobot" class="form-control" value="{{ old('bobot', 10) }}" min="1" max="100">
        </div>
        <div class="col-12"><textarea name="pertanyaan" rows="2" placeholder="Teks soal" required>{{ old('pertanyaan') }}</textarea></div>
        <div class="col-md-4">
          <select name="jenis" id="soal-jenis">
            <option value="pilihan_ganda" @selected(old('jenis') === 'pilihan_ganda')>Pilihan ganda</option>
            <option value="isian" @selected(old('jenis') === 'isian')>Isian singkat</option>
            <option value="esai" @selected(old('jenis') === 'esai')>Esai</option>
          </select>
        </div>
        <div class="col-md-4">
          <select name="kesulitan">
            <option value="mudah" @selected(old('kesulitan') === 'mudah')>Mudah</option>
            <option value="sedang" @selected(old('kesulitan', 'sedang') === 'sedang')>Sedang</option>
            <option value="sulit" @selected(old('kesulitan') === 'sulit')>Sulit</option>
          </select>
        </div>
        <div class="col-md-4"><input class="form-control" name="kompetensi_dasar" value="{{ old('kompetensi_dasar') }}" placeholder="Kompetensi dasar"></div>
        <div class="col-12" id="blok-pilihan">
          <label>Pilihan Jawaban (untuk Pilihan Ganda)</label>
          <div class="row g-2">
            @foreach(['A','B','C','D','E'] as $idx => $huruf)
              <div class="col-md-6"><input class="form-control" name="pilihan[]" placeholder="Pilihan {{ $huruf }}" value="{{ old('pilihan.' . $idx) }}"></div>
            @endforeach
            <div class="col-md-6">
              <select name="kunci" id="select-kunci">
                @foreach(['0'=>'Kunci: A','1'=>'Kunci: B','2'=>'Kunci: C','3'=>'Kunci: D','4'=>'Kunci: E'] as $val => $lbl)
                  <option value="{{ $val }}" @selected(old('kunci') === $val)>{{ $lbl }}</option>
                @endforeach
              </select>
            </div>
          </div>
        </div>
        <div class="col-12 d-none" id="blok-kunci-isian">
          <label>Kunci Jawaban (untuk Isian Singkat)</label>
          <input class="form-control" name="kunci_isian" id="input-kunci-isian" placeholder="Jawaban benar">
        </div>
        <div class="col-12"><button type="submit" class="theme-btn">Simpan Soal</button></div>
      </form>
    </details>
  </div></div>

  <div class="col-lg-5"><div class="lms-card lms-form"><h3>Atur Ujian</h3>
    <form method="POST" action="{{ route('guru.ujian.store') }}">@csrf
      <label>Nama ujian</label><input class="form-control mb-3" name="nama" value="{{ old('nama') }}" placeholder="PTS Ganjil â€“ Matematika" required>
      <div class="row g-3 mb-3">
        <div class="col-12"><label>Kelas &amp; Mapel</label>
          <select name="pengampu_kelas_id" required>
            @foreach($pengampu as $p)<option value="{{ $p->id }}" @selected(old('pengampu_kelas_id') == $p->id)>{{ $p->kelas->nama }} Â· {{ $p->mataPelajaran->nama }}</option>@endforeach
          </select>
        </div>
        <div class="col-6"><label>Jenis</label>
          <select name="jenis">
            <option value="kuis">Kuis</option>
            <option value="pts">PTS</option>
            <option value="pas">PAS</option>
          </select>
        </div>
        <div class="col-6"><label>Durasi (menit)</label><input type="number" class="form-control" name="durasi_menit" value="{{ old('durasi_menit', 90) }}" min="1" required></div>
        <div class="col-6"><label>Jadwal mulai</label><input type="datetime-local" class="form-control" name="mulai_pada" value="{{ old('mulai_pada') }}" required></div>
        <div class="col-6"><label>Jadwal selesai</label><input type="datetime-local" class="form-control" name="selesai_pada" value="{{ old('selesai_pada') }}"></div>
      </div>

      @if($soal->isNotEmpty())
        <h4 class="mb-2">Pilih Soal (opsional)</h4>
        <div class="mb-3" style="max-height:150px;overflow-y:auto">
          @foreach($soal as $s)
            <label class="d-flex align-items-start gap-2 mb-1" style="font-weight:400">
              <input type="checkbox" name="soal_ids[]" value="{{ $s->id }}" class="form-check-input mt-1">
              <span>{{ \Illuminate\Support\Str::limit($s->pertanyaan, 65) }}</span>
            </label>
          @endforeach
        </div>
      @endif

      <h4>Pengacakan</h4>
      <label class="lms-switch"><input type="checkbox" name="acak_soal" value="1" checked> Acak urutan soal</label>
      <label class="lms-switch"><input type="checkbox" name="acak_jawaban" value="1" checked> Acak urutan pilihan jawaban</label>
      <h4 class="mt-3">Keamanan (anti-cheat)</h4>
      <label class="lms-switch"><input type="checkbox" name="wajib_fullscreen" value="1" checked> Wajib layar penuh</label>
      <label class="lms-switch"><input type="checkbox" name="deteksi_pindah_tab" value="1" checked> Deteksi pindah tab/jendela</label>
      <label class="lms-switch"><input type="checkbox" name="blokir_salin" value="1" checked> Blokir salin &amp; tempel</label>
      <label class="lms-switch"><input type="checkbox" name="kunci_otomatis" value="1"> Kunci otomatis setelah 3 pelanggaran</label>
      <button type="submit" class="theme-btn mt-3">Terbitkan Ujian <i class="fa-solid fa-paper-plane"></i></button>
    </form>
  </div></div>

  @if($ujians->isNotEmpty())
  <div class="col-12"><div class="lms-card"><h3>Daftar Ujian Diterbitkan</h3><div class="lms-wrap"><table class="lms-table">
    <thead><tr><th>Nama Ujian</th><th>Kelas &amp; Mapel</th><th>Jenis</th><th>Waktu</th><th>Jumlah Soal</th><th>Aksi</th></tr></thead>
    <tbody>@foreach($ujians as $u)
      <tr>
        <td><b>{{ $u->nama }}</b></td>
        <td>{{ $u->pengampuKelas->kelas->nama ?? '-' }} Â· {{ $u->pengampuKelas->mataPelajaran->nama ?? '-' }}</td>
        <td><span class="lms-pill info">{{ strtoupper($u->jenis) }}</span></td>
        <td>{{ $u->mulai_pada->format('d/m H:i') }} â€“ {{ $u->selesai_pada->format('d/m H:i') }}</td>
        <td>{{ $u->soal_ujians_count }} soal</td>
        <td><a href="{{ route('guru.koreksi', ['ujian_id' => $u->id]) }}" class="lms-btn-sm">Koreksi</a></td>
      </tr>
    @endforeach</tbody>
  </table></div></div></div>
  @endif
</div></div></section>
@endsection
@push('scripts')
<script>
(function () {
  const sj = document.getElementById('soal-jenis');
  const bp = document.getElementById('blok-pilihan');
  const bi = document.getElementById('blok-kunci-isian');
  const sk = document.getElementById('select-kunci');
  const iki = document.getElementById('input-kunci-isian');
  if (!sj) return;
  function syncJenis() {
    const v = sj.value;
    bp.classList.toggle('d-none', v !== 'pilihan_ganda');
    bi.classList.toggle('d-none', v !== 'isian');
    if (v === 'isian') {
      sk.disabled = true;
      iki.name = 'kunci';
    } else if (v === 'pilihan_ganda') {
      sk.disabled = false;
      iki.name = 'kunci_isian';
    } else {
      sk.disabled = true;
      iki.name = 'kunci_isian';
    }
  }
  if (window.jQuery) jQuery(sj).on('change', syncJenis);
  else sj.addEventListener('change', syncJenis);
  syncJenis();
})();
</script>
@endpush

@extends('layouts.guru.app')
@section('title','Buku Nilai & Rekap Rapor')
@section('content')
<section class="section-padding fix lms-bg"><div class="container">
  @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
  @if($errors->any())<div class="alert alert-danger">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif

  @if(! $aktif)
    <div class="lms-card"><p class="mb-0">Anda belum memiliki kelas ajar.</p></div>
  @else
    <form method="GET" class="lms-card lms-form mb-4">
      <label>Kelas &amp; Mata Pelajaran</label>
      <select name="pengampu_id" onchange="this.form.submit()">
        @foreach($pengampuList as $p)
          <option value="{{ $p->id }}" @selected($aktif->id === $p->id)>{{ $p->kelas->nama }} â€“ {{ $p->mataPelajaran->nama }}</option>
        @endforeach
      </select>
    </form>

    <form method="POST" action="{{ route('guru.nilai.simpan', $aktif) }}" class="lms-card lms-form mb-4">
      @csrf
      <h3>Bobot Penilaian</h3>
      <div class="row g-3 align-items-end">
        <div class="col-6 col-md-2"><label>Formatif (%)</label><input type="number" name="formatif" class="form-control w-in" id="w-f" value="{{ $bobot['f'] }}" min="0" max="100" required></div>
        <div class="col-6 col-md-2"><label>Sumatif (%)</label><input type="number" name="sumatif" class="form-control w-in" id="w-s" value="{{ $bobot['s'] }}" min="0" max="100" required></div>
        <div class="col-6 col-md-2"><label>Tugas (%)</label><input type="number" name="tugas" class="form-control w-in" id="w-t" value="{{ $bobot['t'] }}" min="0" max="100" required></div>
        <div class="col-6 col-md-2"><label>Kehadiran (%)</label><input type="number" name="kehadiran" class="form-control w-in" id="w-h" value="{{ $bobot['h'] }}" min="0" max="100" required></div>
        <div class="col-6 col-md-2"><label>KKTP</label><input type="number" name="kktp" class="form-control" id="kktp" value="{{ $bobot['kktp'] }}" min="0" max="100" required></div>
        <div class="col-6 col-md-2"><span id="w-total" class="lms-pill ok">Total 100%</span></div>
        <div class="col-12"><button type="submit" class="theme-btn">Simpan Bobot &amp; Rekap Nilai</button></div>
      </div>
    </form>

    <div class="lms-card">
      <div class="d-flex flex-wrap justify-content-between gap-2">
        <h3>Rekap {{ $aktif->kelas->nama }} â€“ {{ $aktif->mataPelajaran->nama }}</h3>
        <a href="{{ route('guru.nilai.ekspor', $aktif) }}" id="btn-ekspor" class="theme-btn">Ekspor e-Rapor (CSV) <i class="fa-solid fa-download"></i></a>
      </div>
      <div class="lms-wrap"><table class="lms-table" id="tbl-nilai"><thead><tr><th>NISN</th><th>Nama</th><th>Formatif</th><th>Sumatif</th><th>Tugas</th><th>Kehadiran</th><th>Nilai Akhir</th><th>Tindak Lanjut</th></tr></thead><tbody>
      @forelse($rows as $s)
        <tr data-f="{{ $s['formatif'] }}" data-s="{{ $s['sumatif'] }}" data-t="{{ $s['tugas'] }}" data-h="{{ $s['kehadiran'] }}">
          <td>{{ $s['nisn'] }}</td><td><b>{{ $s['nama'] }}</b></td><td>{{ $s['formatif'] }}</td><td>{{ $s['sumatif'] }}</td><td>{{ $s['tugas'] }}</td><td>{{ $s['kehadiran'] }}</td><td><b class="akhir">{{ $s['akhir'] }}</b></td><td class="tl"></td>
        </tr>
      @empty
        <tr><td colspan="8" class="text-center">Belum ada siswa di kelas ini.</td></tr>
      @endforelse
      </tbody></table></div>
      <p class="small mt-3 mb-0">Remedial: nilai di bawah KKTP. Pengayaan: nilai 90 ke atas. Selain itu: tuntas.</p>
    </div>
  @endif
</div></section>
@endsection
@push('scripts')
<script>
(function () {
  const wf = document.getElementById('w-f'), ws = document.getElementById('w-s'),
        wt = document.getElementById('w-t'), wh = document.getElementById('w-h'),
        kktp = document.getElementById('kktp'), wTot = document.getElementById('w-total'),
        tbl = document.getElementById('tbl-nilai');
  if (!wf || !tbl) return;

  function hitung() {
    const f = Number(wf.value || 0), s = Number(ws.value || 0),
          t = Number(wt.value || 0), h = Number(wh.value || 0),
          batas = Number(kktp.value || 75);
    const sum = f + s + t + h;
    wTot.textContent = 'Total ' + sum + '%';
    wTot.className = 'lms-pill ' + (sum === 100 ? 'ok' : 'bad');

    tbl.querySelectorAll('tbody tr[data-f]').forEach(tr => {
      const n = Math.round(((Number(tr.dataset.f)*f + Number(tr.dataset.s)*s + Number(tr.dataset.t)*t + Number(tr.dataset.h)*h) / 100) * 10) / 10;
      tr.querySelector('.akhir').textContent = n;
      const tl = n < batas ? ['Remedial', 'bad'] : (n >= 90 ? ['Pengayaan', 'info'] : ['Tuntas', 'ok']);
      tr.querySelector('.tl').innerHTML = `<span class="lms-pill ${tl[1]}">${tl[0]}</span>`;
    });
  }
  [wf, ws, wt, wh, kktp].forEach(el => el.addEventListener('input', hitung));
  hitung();
})();
</script>
@endpush

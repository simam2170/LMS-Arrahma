@extends('layouts.guru.app')
@section('title','Koreksi Otomatis & Manual')
@section('content')
<section class="section-padding fix lms-bg"><div class="container">
  @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
  @if($errors->any())<div class="alert alert-danger">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif

  <div class="lms-card">
    @if($daftarUjian->isEmpty())
      <p class="mb-0">Belum ada ujian yang diterbitkan. Buat ujian di menu Ujian terlebih dahulu.</p>
    @else
      <form method="GET" class="mb-3 lms-form">
        <label>Pilih Ujian</label>
        <select name="ujian_id" onchange="this.form.submit()">
          @foreach($daftarUjian as $du)
            <option value="{{ $du->id }}" @selected($ujian && $ujian->id === $du->id)>
              {{ $du->nama }} Â· {{ $du->pengampuKelas->kelas->nama ?? '-' }}
            </option>
          @endforeach
        </select>
      </form>

      <div class="d-flex flex-wrap justify-content-between gap-2">
        <h3>{{ $ujian->nama }} Â· {{ $ujian->pengampuKelas->kelas->nama ?? '-' }}</h3>
        <span class="lms-pill info">Objektif dinilai otomatis (maks {{ $maksObjektif }})</span>
      </div>
      <p>Isi skor esai sesuai bobot tiap soal. Gunakan <b>Tab</b> untuk pindah kolom dengan cepat; total dihitung otomatis.</p>

      @if($percobaans->isEmpty())
        <p class="text-muted mb-0">Belum ada siswa yang mengerjakan ujian ini.</p>
      @else
      <form method="POST" action="{{ route('guru.koreksi.simpan', $ujian) }}">
        @csrf
        <div class="lms-wrap"><table class="lms-table" id="tbl-koreksi"><thead><tr><th>Siswa</th><th>Objektif (auto)</th>@foreach($soalEsai as $i=>$se)<th>Esai {{ $i+1 }} (/{{ $se->bobot }})</th>@endforeach<th>Jawaban</th><th>Total</th></tr></thead><tbody>
        @foreach($percobaans as $p)
          @php
            $objSkor = $p->jawabanUjians->whereNotIn('soal_ujian_id', $soalEsai->pluck('id'))->sum('skor');
          @endphp
          <tr>
            <td><b>{{ $p->siswa->nama ?? '-' }}</b></td>
            <td class="obj" data-v="{{ $objSkor }}">{{ $objSkor }}</td>
            @foreach($soalEsai as $se)
              @php $jwb = $p->jawabanUjians->firstWhere('soal_ujian_id', $se->id); @endphp
              <td><input type="number" step="0.5" class="form-control sm esai" name="skor[{{ $p->id }}][{{ $se->id }}]" min="0" max="{{ $se->bobot }}" value="{{ $jwb?->skor ?? 0 }}"></td>
            @endforeach
            <td>
              <details>
                <summary class="lms-pill info" style="cursor:pointer">Lihat</summary>
                @forelse($soalEsai as $idx => $se)
                  @php $jwb = $p->jawabanUjians->firstWhere('soal_ujian_id', $se->id); @endphp
                  <div class="mt-1"><small><b>Esai {{ $idx+1 }}:</b> {{ $jwb?->jawaban ?: '(kosong)' }}</small></div>
                @empty
                  <small>Tidak ada soal esai.</small>
                @endforelse
              </details>
            </td>
            <td><b class="tot">{{ $p->nilai ?? 0 }}</b></td>
          </tr>
        @endforeach
        </tbody></table></div>
        <button type="submit" class="theme-btn mt-3">Simpan Hasil Koreksi <i class="fa-solid fa-check"></i></button>
      </form>
      @endif
    @endif
  </div>
</div></section>
@endsection
@push('scripts')
<script>
(function () {
  const tbl = document.getElementById('tbl-koreksi');
  if (!tbl) return;
  const totalBobot = Math.max(1, {{ $ujian ? (int) $ujian->soalUjians->sum('bobot') : 1 }});
  function hitungRow(tr) {
    const obj = Number(tr.querySelector('.obj')?.dataset.v || 0);
    const esai = [...tr.querySelectorAll('.esai')].reduce((a, i) => a + Number(i.value || 0), 0);
    const nilai = Math.round(((obj + esai) / totalBobot) * 100 * 10) / 10;
    tr.querySelector('.tot').textContent = nilai;
  }
  tbl.querySelectorAll('tbody tr').forEach(hitungRow);
  tbl.addEventListener('input', e => {
    if (e.target.classList.contains('esai')) hitungRow(e.target.closest('tr'));
  });
})();
</script>
@endpush

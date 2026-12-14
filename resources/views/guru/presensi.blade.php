@extends('layouts.guru')
@section('title','Kontrol Presensi Kelas')
@section('content')
<section class="section-padding fix lms-bg"><div class="container"><div class="row g-4">
  <div class="col-lg-4"><div class="lms-card lms-form"><h3>Sesi Presensi</h3>
    <label>Kelas</label>
    <select id="kelas">
      @foreach($kelas as $k)
        <option value="{{ $k->id }}" @selected($sesiAktif && $sesiAktif->kelas_id == $k->id)>{{ $k->nama }}</option>
      @endforeach
    </select>
    <label class="mt-3">Pertemuan ke-</label>
    <input type="number" id="pertemuan" class="form-control" value="{{ $sesiAktif->pertemuan_ke ?? 1 }}" min="1">
    <label class="mt-3">Durasi sesi (menit)</label>
    <input type="number" id="durasi" class="form-control" value="{{ $sesiAktif->durasi_menit ?? 15 }}" min="1">
    <div class="text-center my-4">
      <div class="lms-code" id="kode-aktif">––––––</div>
      <span id="status-sesi" class="lms-pill">Sesi ditutup</span> <small id="sisa" class="ms-2"></small>
    </div>
    <button type="button" id="btn-kode" class="theme-btn">Buka Sesi & Buat Kode</button>
    <button type="button" id="btn-tutup" class="lms-btn-sm no ms-2">Tutup</button>
  </div></div>

  <div class="col-lg-8"><div class="lms-card">
    <div class="d-flex justify-content-between flex-wrap gap-2"><h3>Kehadiran Real-time</h3>
      <div>
        <span class="lms-pill ok">Hadir <b id="c-h">0</b></span>
        <span class="lms-pill info">Izin <b id="c-i">0</b></span>
        <span class="lms-pill warn">Sakit <b id="c-s">0</b></span>
        <span class="lms-pill bad">Belum/Alpa <b id="c-a">0</b></span>
      </div>
    </div>
    <div class="lms-wrap"><table class="lms-table" id="tbl-hadir">
      <thead><tr><th>Siswa</th><th>Status</th><th>Jam</th><th>Ubah manual</th></tr></thead>
      <tbody id="tbody-kehadiran">
        <tr><td colspan="4" class="text-center">Pilih kelas lalu buka sesi.</td></tr>
      </tbody>
    </table></div>
  </div></div>

  <div class="col-12"><div class="lms-card"><h3>Pengajuan Izin / Sakit</h3><div class="lms-wrap"><table class="lms-table">
    <thead><tr><th>Siswa</th><th>Jenis</th><th>Tanggal</th><th>Keterangan</th><th>Surat</th><th>Keputusan</th></tr></thead><tbody>
    @foreach($izin as $z)<tr><td><b>{{ $z[0] }}</b></td><td>{{ $z[1] }}</td><td>{{ $z[2] }}</td><td>{{ $z[3] }}</td><td><a href="#" class="lms-pill info">Lihat foto</a></td>
      <td class="keputusan"><button type="button" class="lms-btn-sm ok izin-ok">Setujui</button> <button type="button" class="lms-btn-sm no izin-no">Tolak</button></td></tr>@endforeach
  </tbody></table></div></div></div>
</div></div></section>
@endsection

@push('scripts')
<script>
window.PRESENSI = {
  buka:  "{{ route('guru.presensi.buka') }}",
  data:  "{{ route('guru.presensi.data', ':id') }}",
  tutup: "{{ route('guru.presensi.tutup', ':id') }}",
  ubah:  "{{ route('guru.presensi.ubah', [':id', ':siswa']) }}",
  sesiAktifId: {{ $sesiAktif->id ?? 'null' }},
};
</script>
<script src="{{ asset('lms/assets/js/guru-presensi.js') }}"></script>
@endpush
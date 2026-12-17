@php
    // Saat tambah baru, pilih otomatis semester yang sedang aktif
    $semesterTerpilih = old('tahun_ajaran_id', $nilai->tahun_ajaran_id ?? optional($daftarTahun->firstWhere('aktif', true))->id);
@endphp

<div class="title title-xs title-wth-divider text-primary text-uppercase my-4"><span>Siswa &amp; Mata Pelajaran</span></div>
<div class="row gx-3">
    <div class="col-sm-4">
        <div class="form-group">
            <label class="form-label">Siswa</label>
            <select class="form-select @error('siswa_id') is-invalid @enderror" name="siswa_id">
                <option value="">--</option>
                @foreach ($daftarSiswa as $s)
                    <option value="{{ $s->id }}" {{ old('siswa_id', $nilai->siswa_id ?? '') == $s->id ? 'selected' : '' }}>{{ $s->user->name }}{{ $s->nis ? ' (' . $s->nis . ')' : '' }}{{ $s->rombel ? ' - ' . $s->rombel->nama : '' }}</option>
                @endforeach
            </select>
            @error('siswa_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            @if ($daftarSiswa->isEmpty())
                <small class="form-text text-muted">Belum ada siswa. Tambahkan di menu Pengguna &gt; Data Siswa.</small>
            @endif
        </div>
    </div>
    <div class="col-sm-4">
        <div class="form-group">
            <label class="form-label">Mata Pelajaran</label>
            <select class="form-select @error('mapel_id') is-invalid @enderror" name="mapel_id">
                <option value="">--</option>
                @foreach ($daftarMapel as $m)
                    <option value="{{ $m->id }}" {{ old('mapel_id', $nilai->mapel_id ?? '') == $m->id ? 'selected' : '' }}>{{ $m->nama }}</option>
                @endforeach
            </select>
            @error('mapel_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
    <div class="col-sm-4">
        <div class="form-group">
            <label class="form-label">Semester</label>
            <select class="form-select @error('tahun_ajaran_id') is-invalid @enderror" name="tahun_ajaran_id">
                <option value="">--</option>
                @foreach ($daftarTahun as $t)
                    <option value="{{ $t->id }}" {{ $semesterTerpilih == $t->id ? 'selected' : '' }}>{{ $t->nama }} - {{ $t->semester }}{{ $t->aktif ? ' (aktif)' : '' }}</option>
                @endforeach
            </select>
            @error('tahun_ajaran_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
</div>

<div class="title title-xs title-wth-divider text-primary text-uppercase my-4"><span>Nilai (0 - 100)</span></div>
<div class="row gx-3">
    <div class="col-sm-4">
        <div class="form-group">
            <label class="form-label">Tugas <small class="text-muted">(30%)</small></label>
            <input class="form-control @error('tugas') is-invalid @enderror" type="number" step="0.01" min="0" max="100" name="tugas" value="{{ old('tugas', $nilai->tugas ?? '') }}" />
            @error('tugas')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
    <div class="col-sm-4">
        <div class="form-group">
            <label class="form-label">UTS <small class="text-muted">(30%)</small></label>
            <input class="form-control @error('uts') is-invalid @enderror" type="number" step="0.01" min="0" max="100" name="uts" value="{{ old('uts', $nilai->uts ?? '') }}" />
            @error('uts')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
    <div class="col-sm-4">
        <div class="form-group">
            <label class="form-label">UAS <small class="text-muted">(40%)</small></label>
            <input class="form-control @error('uas') is-invalid @enderror" type="number" step="0.01" min="0" max="100" name="uas" value="{{ old('uas', $nilai->uas ?? '') }}" />
            @error('uas')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
</div>
<small class="form-text text-muted">Nilai akhir dihitung otomatis saat disimpan.</small>

<div class="d-flex justify-content-end mt-4">
    <a href="{{ route('admin.nilai.index') }}" class="btn btn-secondary me-2">Batal</a>
    <button type="submit" class="btn btn-primary">Simpan</button>
</div>

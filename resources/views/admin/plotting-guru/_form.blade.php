<div class="title title-xs title-wth-divider text-primary text-uppercase my-4"><span>Penugasan Guru</span></div>
<div class="row gx-3">
    <div class="col-sm-4">
        <div class="form-group">
            <label class="form-label">Rombel</label>
            <select class="form-select @error('rombel_id') is-invalid @enderror" name="rombel_id">
                <option value="">--</option>
                @foreach ($daftarRombel as $r)
                    <option value="{{ $r->id }}" {{ old('rombel_id', $plotting->rombel_id ?? '') == $r->id ? 'selected' : '' }}>{{ $r->nama }} ({{ $r->tahunAjaran->nama }} - {{ $r->tahunAjaran->semester }})</option>
                @endforeach
            </select>
            @error('rombel_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            @if ($daftarRombel->isEmpty())
                <small class="form-text text-muted">Belum ada rombel. Buat dulu di Kelas &amp; Rombel.</small>
            @endif
        </div>
    </div>
    <div class="col-sm-4">
        <div class="form-group">
            <label class="form-label">Mata Pelajaran</label>
            <select class="form-select @error('mapel_id') is-invalid @enderror" name="mapel_id">
                <option value="">--</option>
                @foreach ($daftarMapel as $m)
                    <option value="{{ $m->id }}" {{ old('mapel_id', $plotting->mapel_id ?? '') == $m->id ? 'selected' : '' }}>{{ $m->nama }}</option>
                @endforeach
            </select>
            @error('mapel_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            @if ($daftarMapel->isEmpty())
                <small class="form-text text-muted">Belum ada mata pelajaran. Buat dulu di menu Mata Pelajaran.</small>
            @endif
        </div>
    </div>
    <div class="col-sm-4">
        <div class="form-group">
            <label class="form-label">Guru Pengampu</label>
            <select class="form-select @error('guru_id') is-invalid @enderror" name="guru_id">
                <option value="">--</option>
                @foreach ($daftarGuru as $g)
                    <option value="{{ $g->id }}" {{ old('guru_id', $plotting->guru_id ?? '') == $g->id ? 'selected' : '' }}>{{ $g->user->name }}</option>
                @endforeach
            </select>
            @error('guru_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            @if ($daftarGuru->isEmpty())
                <small class="form-text text-muted">Belum ada guru. Tambahkan di menu Pengguna &gt; Data Guru.</small>
            @endif
        </div>
    </div>
</div>

<div class="d-flex justify-content-end mt-4">
    <a href="{{ route('admin.plotting-guru.index') }}" class="btn btn-secondary me-2">Batal</a>
    <button type="submit" class="btn btn-primary">Simpan</button>
</div>

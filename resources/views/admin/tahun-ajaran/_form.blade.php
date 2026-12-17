<div class="title title-xs title-wth-divider text-primary text-uppercase my-4"><span>Informasi Tahun Ajaran</span></div>
<div class="row gx-3">
    <div class="col-sm-6">
        <div class="form-group">
            <label class="form-label">Tahun Ajaran</label>
            <input class="form-control @error('nama') is-invalid @enderror" type="text" name="nama" placeholder="2026/2027" value="{{ old('nama', $tahunAjaran->nama ?? '') }}" />
            @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
    <div class="col-sm-6">
        <div class="form-group">
            <label class="form-label">Semester</label>
            <select class="form-select @error('semester') is-invalid @enderror" name="semester">
                <option value="">--</option>
                <option value="Ganjil" {{ old('semester', $tahunAjaran->semester ?? '') == 'Ganjil' ? 'selected' : '' }}>Ganjil</option>
                <option value="Genap" {{ old('semester', $tahunAjaran->semester ?? '') == 'Genap' ? 'selected' : '' }}>Genap</option>
            </select>
            @error('semester')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
</div>
<div class="row gx-3">
    <div class="col-sm-6">
        <div class="form-group">
            <label class="form-label">Tanggal Mulai</label>
            <input class="form-control @error('tanggal_mulai') is-invalid @enderror" type="date" name="tanggal_mulai" value="{{ old('tanggal_mulai', isset($tahunAjaran) ? $tahunAjaran->tanggal_mulai->format('Y-m-d') : '') }}" />
            @error('tanggal_mulai')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
    <div class="col-sm-6">
        <div class="form-group">
            <label class="form-label">Tanggal Selesai</label>
            <input class="form-control @error('tanggal_selesai') is-invalid @enderror" type="date" name="tanggal_selesai" value="{{ old('tanggal_selesai', isset($tahunAjaran) ? $tahunAjaran->tanggal_selesai->format('Y-m-d') : '') }}" />
            @error('tanggal_selesai')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
</div>
<div class="form-check mb-3">
    <input type="checkbox" class="form-check-input" id="aktif" name="aktif" value="1" {{ old('aktif', $tahunAjaran->aktif ?? false) ? 'checked' : '' }}>
    <label class="form-check-label" for="aktif">Jadikan semester aktif (semester aktif lainnya otomatis nonaktif)</label>
</div>

<div class="d-flex justify-content-end mt-4">
    <a href="{{ route('admin.tahun-ajaran.index') }}" class="btn btn-secondary me-2">Batal</a>
    <button type="submit" class="btn btn-primary">Simpan</button>
</div>

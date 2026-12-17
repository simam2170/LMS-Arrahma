<div class="title title-xs title-wth-divider text-primary text-uppercase my-4"><span>Data Mata Pelajaran</span></div>
<div class="row gx-3">
    <div class="col-sm-4">
        <div class="form-group">
            <label class="form-label">Kode</label>
            <input class="form-control @error('kode') is-invalid @enderror" type="text" name="kode" placeholder="MTK" value="{{ old('kode', $mapel->kode ?? '') }}" />
            @error('kode')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
    <div class="col-sm-8">
        <div class="form-group">
            <label class="form-label">Nama Mata Pelajaran</label>
            <input class="form-control @error('nama') is-invalid @enderror" type="text" name="nama" placeholder="Matematika" value="{{ old('nama', $mapel->nama ?? '') }}" />
            @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
</div>
<div class="row gx-3">
    <div class="col-sm-6">
        <div class="form-group">
            <label class="form-label">Kelompok</label>
            <select class="form-select @error('kelompok') is-invalid @enderror" name="kelompok">
                <option value="">--</option>
                @foreach (['Wajib', 'Peminatan'] as $k)
                    <option value="{{ $k }}" {{ old('kelompok', $mapel->kelompok ?? '') == $k ? 'selected' : '' }}>{{ $k }}</option>
                @endforeach
            </select>
            @error('kelompok')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
    <div class="col-sm-6">
        <div class="form-group">
            <label class="form-label">Fase <small class="text-muted">(opsional)</small></label>
            <select class="form-select @error('fase') is-invalid @enderror" name="fase">
                <option value="">--</option>
                <option value="E" {{ old('fase', $mapel->fase ?? '') == 'E' ? 'selected' : '' }}>Fase E (kelas X)</option>
                <option value="F" {{ old('fase', $mapel->fase ?? '') == 'F' ? 'selected' : '' }}>Fase F (kelas XI-XII)</option>
            </select>
            @error('fase')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
</div>

<div class="d-flex justify-content-end mt-4">
    <a href="{{ route('admin.mapel.index') }}" class="btn btn-secondary me-2">Batal</a>
    <button type="submit" class="btn btn-primary">Simpan</button>
</div>

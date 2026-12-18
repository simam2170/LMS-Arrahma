<div class="title title-xs title-wth-divider text-primary text-uppercase my-4"><span>Isi Pengumuman</span></div>
<div class="row gx-3">
    <div class="col-sm-8">
        <div class="form-group">
            <label class="form-label">Judul</label>
            <input class="form-control @error('judul') is-invalid @enderror" type="text" name="judul" value="{{ old('judul', $pengumuman->judul ?? '') }}" />
            @error('judul')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
    <div class="col-sm-4">
        <div class="form-group">
            <label class="form-label">Kategori</label>
            <select class="form-select @error('kategori') is-invalid @enderror" name="kategori">
                @foreach (['Umum', 'Akademik', 'Ujian', 'Kegiatan'] as $k)
                    <option value="{{ $k }}" {{ old('kategori', $pengumuman->kategori ?? 'Umum') == $k ? 'selected' : '' }}>{{ $k }}</option>
                @endforeach
            </select>
            @error('kategori')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
</div>
<div class="row gx-3">
    <div class="col-sm-12">
        <div class="form-group">
            <label class="form-label">Poster / Gambar Pengumuman <small class="text-muted">(JPG, PNG, WEBP, maks. 5 MB)</small></label>
            <input class="form-control @error('gambar') is-invalid @enderror" type="file" name="gambar" accept="image/*" />
            @error('gambar')<div class="invalid-feedback">{{ $message }}</div>@enderror
            @if (!empty($pengumuman?->gambar))
                <div class="mt-2">
                    <img src="{{ asset('storage/' . $pengumuman->gambar) }}" alt="{{ $pengumuman->judul }}" class="img-thumbnail" style="max-height: 180px;">
                    <div class="form-check mt-2">
                        <input type="checkbox" class="form-check-input" id="hapus_gambar" name="hapus_gambar" value="1">
                        <label class="form-check-label text-danger" for="hapus_gambar">Hapus poster saat ini</label>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
<div class="row gx-3">
    <div class="col-sm-12">
        <div class="form-group">
            <label class="form-label">Isi / Keterangan <small class="text-muted">(opsional jika memakai poster)</small></label>
            <textarea class="form-control @error('isi') is-invalid @enderror" rows="5" name="isi" placeholder="Tulis keterangan singkat pengumuman (opsional)">{{ old('isi', $pengumuman->isi ?? '') }}</textarea>
            @error('isi')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
</div>

<div class="title title-xs title-wth-divider text-primary text-uppercase my-4"><span>Publikasi</span></div>
<div class="row gx-3">
    <div class="col-sm-6">
        <div class="form-group">
            <label class="form-label">Status</label>
            <select class="form-select @error('status') is-invalid @enderror" name="status">
                <option value="Draft" {{ old('status', $pengumuman->status ?? 'Draft') == 'Draft' ? 'selected' : '' }}>Draft (belum tampil di landing)</option>
                <option value="Terbit" {{ old('status', $pengumuman->status ?? 'Draft') == 'Terbit' ? 'selected' : '' }}>Terbit (tampil di landing)</option>
            </select>
            @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
</div>

<div class="d-flex justify-content-end mt-4">
    <a href="{{ route('admin.pengumuman.index') }}" class="btn btn-secondary me-2">Batal</a>
    <button type="submit" class="btn btn-primary">Simpan</button>
</div>

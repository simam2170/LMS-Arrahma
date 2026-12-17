@php
    // Saat tambah baru, pilih otomatis semester yang sedang aktif
    $terpilih = old('tahun_ajaran_id', $rombel->tahun_ajaran_id ?? optional($daftarTahun->firstWhere('aktif', true))->id);
@endphp

<div class="title title-xs title-wth-divider text-primary text-uppercase my-4"><span>Informasi Rombel</span></div>
<div class="row gx-3">
    <div class="col-sm-6">
        <div class="form-group">
            <label class="form-label">Tahun Ajaran</label>
            <select class="form-select @error('tahun_ajaran_id') is-invalid @enderror" name="tahun_ajaran_id">
                <option value="">--</option>
                @foreach ($daftarTahun as $t)
                    <option value="{{ $t->id }}" {{ $terpilih == $t->id ? 'selected' : '' }}>{{ $t->nama }} - {{ $t->semester }}{{ $t->aktif ? ' (aktif)' : '' }}</option>
                @endforeach
            </select>
            @error('tahun_ajaran_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
    <div class="col-sm-6">
        <div class="form-group">
            <label class="form-label">Nama Rombel</label>
            <input class="form-control @error('nama') is-invalid @enderror" type="text" name="nama" placeholder="X IPA 1" value="{{ old('nama', $rombel->nama ?? '') }}" />
            @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
</div>
<div class="row gx-3">
    <div class="col-sm-6">
        <div class="form-group">
            <label class="form-label">Tingkat</label>
            <select class="form-select @error('tingkat') is-invalid @enderror" name="tingkat">
                <option value="">--</option>
                @foreach (['X', 'XI', 'XII'] as $tingkat)
                    <option value="{{ $tingkat }}" {{ old('tingkat', $rombel->tingkat ?? '') == $tingkat ? 'selected' : '' }}>{{ $tingkat }}</option>
                @endforeach
            </select>
            @error('tingkat')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
    <div class="col-sm-6">
        <div class="form-group">
            <label class="form-label">Jurusan <small class="text-muted">(opsional)</small></label>
            <input class="form-control @error('jurusan') is-invalid @enderror" type="text" name="jurusan" placeholder="IPA / IPS / TKJ" value="{{ old('jurusan', $rombel->jurusan ?? '') }}" />
            @error('jurusan')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
</div>

<div class="title title-xs title-wth-divider text-primary text-uppercase my-4"><span>Wali Kelas</span></div>
<div class="row gx-3">
    <div class="col-sm-6">
        <div class="form-group">
            <label class="form-label">Wali Kelas <small class="text-muted">(opsional)</small></label>
            <select class="form-select @error('wali_kelas_id') is-invalid @enderror" name="wali_kelas_id">
                <option value="">-- Belum ditunjuk --</option>
                @foreach ($daftarGuru as $guru)
                    <option value="{{ $guru->id }}" {{ old('wali_kelas_id', $rombel->wali_kelas_id ?? '') == $guru->id ? 'selected' : '' }}>{{ $guru->name }}</option>
                @endforeach
            </select>
            @error('wali_kelas_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            @if ($daftarGuru->isEmpty())
                <small class="form-text text-muted">Belum ada data guru. Tambahkan guru di menu Pengguna, lalu tunjuk wali kelasnya di sini.</small>
            @endif
        </div>
    </div>
</div>

<div class="d-flex justify-content-end mt-4">
    <a href="{{ route('admin.rombel.index') }}" class="btn btn-secondary me-2">Batal</a>
    <button type="submit" class="btn btn-primary">Simpan</button>
</div>

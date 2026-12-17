<div class="title title-xs title-wth-divider text-primary text-uppercase my-4"><span>Akun Login</span></div>
<div class="row gx-3">
    <div class="col-sm-6">
        <div class="form-group">
            <label class="form-label">Nama Lengkap</label>
            <input class="form-control @error('name') is-invalid @enderror" type="text" name="name" placeholder="Nama beserta gelar" value="{{ old('name', $guru->user->name ?? '') }}" />
            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
    <div class="col-sm-6">
        <div class="form-group">
            <label class="form-label">Email</label>
            <input class="form-control @error('email') is-invalid @enderror" type="email" name="email" placeholder="guru@sekolah.sch.id" value="{{ old('email', $guru->user->email ?? '') }}" />
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
</div>
<div class="row gx-3">
    <div class="col-sm-6">
        <div class="form-group">
            <label class="form-label">Password</label>
            <input class="form-control @error('password') is-invalid @enderror" type="password" name="password" placeholder="Minimal 8 karakter" autocomplete="new-password" />
            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
            @isset($guru)
                <small class="form-text text-muted">Kosongkan kalau password tidak ingin diganti.</small>
            @endisset
        </div>
    </div>
</div>

<div class="title title-xs title-wth-divider text-primary text-uppercase my-4"><span>Data Guru</span></div>
<div class="row gx-3">
    <div class="col-sm-6">
        <div class="form-group">
            <label class="form-label">NIP <small class="text-muted">(opsional)</small></label>
            <input class="form-control @error('nip') is-invalid @enderror" type="text" name="nip" value="{{ old('nip', $guru->nip ?? '') }}" />
            @error('nip')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
    <div class="col-sm-6">
        <div class="form-group">
            <label class="form-label">Jenis Kelamin</label>
            <select class="form-select @error('jenis_kelamin') is-invalid @enderror" name="jenis_kelamin">
                <option value="">--</option>
                <option value="L" {{ old('jenis_kelamin', $guru->jenis_kelamin ?? '') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                <option value="P" {{ old('jenis_kelamin', $guru->jenis_kelamin ?? '') == 'P' ? 'selected' : '' }}>Perempuan</option>
            </select>
            @error('jenis_kelamin')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
</div>
<div class="row gx-3">
    <div class="col-sm-6">
        <div class="form-group">
            <label class="form-label">No. HP</label>
            <input class="form-control @error('no_hp') is-invalid @enderror" type="text" name="no_hp" value="{{ old('no_hp', $guru->no_hp ?? '') }}" />
            @error('no_hp')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
</div>
<div class="row gx-3">
    <div class="col-sm-12">
        <div class="form-group">
            <label class="form-label">Alamat</label>
            <textarea class="form-control" rows="3" name="alamat" placeholder="Alamat lengkap">{{ old('alamat', $guru->alamat ?? '') }}</textarea>
        </div>
    </div>
</div>

<div class="d-flex justify-content-end mt-4">
    <a href="{{ route('admin.guru.index') }}" class="btn btn-secondary me-2">Batal</a>
    <button type="submit" class="btn btn-primary">Simpan</button>
</div>

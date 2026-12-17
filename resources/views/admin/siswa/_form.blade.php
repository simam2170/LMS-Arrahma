<div class="title title-xs title-wth-divider text-primary text-uppercase my-4"><span>Akun Login</span></div>
<div class="row gx-3">
    <div class="col-sm-6">
        <div class="form-group">
            <label class="form-label">Nama Lengkap</label>
            <input class="form-control @error('name') is-invalid @enderror" type="text" name="name" value="{{ old('name', $siswa->user->name ?? '') }}" />
            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
    <div class="col-sm-6">
        <div class="form-group">
            <label class="form-label">Email</label>
            <input class="form-control @error('email') is-invalid @enderror" type="email" name="email" placeholder="siswa@sekolah.sch.id" value="{{ old('email', $siswa->user->email ?? '') }}" />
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
            @isset($siswa)
                <small class="form-text text-muted">Kosongkan kalau password tidak ingin diganti.</small>
            @endisset
        </div>
    </div>
</div>

<div class="title title-xs title-wth-divider text-primary text-uppercase my-4"><span>Data Siswa</span></div>
<div class="row gx-3">
    <div class="col-sm-6">
        <div class="form-group">
            <label class="form-label">NIS <small class="text-muted">(opsional)</small></label>
            <input class="form-control @error('nis') is-invalid @enderror" type="text" name="nis" value="{{ old('nis', $siswa->nis ?? '') }}" />
            @error('nis')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
    <div class="col-sm-6">
        <div class="form-group">
            <label class="form-label">NISN <small class="text-muted">(opsional)</small></label>
            <input class="form-control @error('nisn') is-invalid @enderror" type="text" name="nisn" value="{{ old('nisn', $siswa->nisn ?? '') }}" />
            @error('nisn')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
</div>
<div class="row gx-3">
    <div class="col-sm-4">
        <div class="form-group">
            <label class="form-label">Jenis Kelamin</label>
            <select class="form-select @error('jenis_kelamin') is-invalid @enderror" name="jenis_kelamin">
                <option value="">--</option>
                <option value="L" {{ old('jenis_kelamin', $siswa->jenis_kelamin ?? '') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                <option value="P" {{ old('jenis_kelamin', $siswa->jenis_kelamin ?? '') == 'P' ? 'selected' : '' }}>Perempuan</option>
            </select>
            @error('jenis_kelamin')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
    <div class="col-sm-4">
        <div class="form-group">
            <label class="form-label">Tempat Lahir</label>
            <input class="form-control @error('tempat_lahir') is-invalid @enderror" type="text" name="tempat_lahir" value="{{ old('tempat_lahir', $siswa->tempat_lahir ?? '') }}" />
            @error('tempat_lahir')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
    <div class="col-sm-4">
        <div class="form-group">
            <label class="form-label">Tanggal Lahir</label>
            <input class="form-control @error('tanggal_lahir') is-invalid @enderror" type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', isset($siswa) && $siswa->tanggal_lahir ? $siswa->tanggal_lahir->format('Y-m-d') : '') }}" />
            @error('tanggal_lahir')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
</div>
<div class="row gx-3">
    <div class="col-sm-6">
        <div class="form-group">
            <label class="form-label">No. HP</label>
            <input class="form-control @error('no_hp') is-invalid @enderror" type="text" name="no_hp" value="{{ old('no_hp', $siswa->no_hp ?? '') }}" />
            @error('no_hp')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
</div>
<div class="row gx-3">
    <div class="col-sm-12">
        <div class="form-group">
            <label class="form-label">Alamat</label>
            <textarea class="form-control" rows="3" name="alamat" placeholder="Alamat lengkap">{{ old('alamat', $siswa->alamat ?? '') }}</textarea>
        </div>
    </div>
</div>

<div class="title title-xs title-wth-divider text-primary text-uppercase my-4"><span>Penempatan Kelas</span></div>
<div class="row gx-3">
    <div class="col-sm-6">
        <div class="form-group">
            <label class="form-label">Rombel <small class="text-muted">(opsional)</small></label>
            <select class="form-select @error('rombel_id') is-invalid @enderror" name="rombel_id">
                <option value="">-- Belum ditempatkan --</option>
                @foreach ($daftarRombel as $r)
                    <option value="{{ $r->id }}" {{ old('rombel_id', $siswa->rombel_id ?? '') == $r->id ? 'selected' : '' }}>{{ $r->nama }} ({{ $r->tahunAjaran->nama }} - {{ $r->tahunAjaran->semester }})</option>
                @endforeach
            </select>
            @error('rombel_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            @if ($daftarRombel->isEmpty())
                <small class="form-text text-muted">Belum ada rombel. Buat dulu di menu Akademik &gt; Kelas &amp; Rombel.</small>
            @endif
        </div>
    </div>
</div>

<div class="d-flex justify-content-end mt-4">
    <a href="{{ route('admin.siswa.index') }}" class="btn btn-secondary me-2">Batal</a>
    <button type="submit" class="btn btn-primary">Simpan</button>
</div>

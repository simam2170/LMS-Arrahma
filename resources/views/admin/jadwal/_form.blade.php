<div class="title title-xs title-wth-divider text-primary text-uppercase my-4"><span>Jadwal Pelajaran</span></div>
<div class="row gx-3">
    <div class="col-sm-8">
        <div class="form-group">
            <label class="form-label">Pelajaran (Rombel - Mapel - Guru)</label>
            <select class="form-select @error('plotting_id') is-invalid @enderror" name="plotting_id">
                <option value="">--</option>
                @foreach ($daftarPlotting as $p)
                    <option value="{{ $p->id }}" {{ old('plotting_id', $jadwal->plotting_id ?? '') == $p->id ? 'selected' : '' }}>{{ $p->rombel->nama }} - {{ $p->mapel->nama }} - {{ $p->guru->user->name }}</option>
                @endforeach
            </select>
            @error('plotting_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            @if ($daftarPlotting->isEmpty())
                <small class="form-text text-muted">Belum ada plotting guru. Buat dulu di menu Kurikulum &gt; Plotting Guru.</small>
            @endif
        </div>
    </div>
    <div class="col-sm-4">
        <div class="form-group">
            <label class="form-label">Hari</label>
            <select class="form-select @error('hari') is-invalid @enderror" name="hari">
                <option value="">--</option>
                @foreach (\App\Models\Jadwal::HARI as $no => $nama)
                    <option value="{{ $no }}" {{ old('hari', $jadwal->hari ?? '') == $no ? 'selected' : '' }}>{{ $nama }}</option>
                @endforeach
            </select>
            @error('hari')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
</div>
<div class="row gx-3">
    <div class="col-sm-4">
        <div class="form-group">
            <label class="form-label">Jam Mulai</label>
            <input class="form-control @error('jam_mulai') is-invalid @enderror" type="time" name="jam_mulai" value="{{ old('jam_mulai', isset($jadwal) ? substr($jadwal->jam_mulai, 0, 5) : '') }}" />
            @error('jam_mulai')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
    <div class="col-sm-4">
        <div class="form-group">
            <label class="form-label">Jam Selesai</label>
            <input class="form-control @error('jam_selesai') is-invalid @enderror" type="time" name="jam_selesai" value="{{ old('jam_selesai', isset($jadwal) ? substr($jadwal->jam_selesai, 0, 5) : '') }}" />
            @error('jam_selesai')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
    <div class="col-sm-4">
        <div class="form-group">
            <label class="form-label">Ruang <small class="text-muted">(opsional)</small></label>
            <input class="form-control @error('ruang') is-invalid @enderror" type="text" name="ruang" placeholder="R. 101" value="{{ old('ruang', $jadwal->ruang ?? '') }}" />
            @error('ruang')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
</div>

<div class="d-flex justify-content-end mt-4">
    <a href="{{ route('admin.jadwal.index') }}" class="btn btn-secondary me-2">Batal</a>
    <button type="submit" class="btn btn-primary">Simpan</button>
</div>

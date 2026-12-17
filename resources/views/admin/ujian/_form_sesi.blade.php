<div class="row gx-3">
    <div class="col-md-3">
        <div class="form-group">
            <label class="form-label">Rombel</label>
            <select class="form-select @error('rombel_id') is-invalid @enderror" name="rombel_id">
                <option value="">--</option>
                @foreach ($daftarRombel as $r)
                    <option value="{{ $r->id }}" {{ old('rombel_id', $sesi->rombel_id ?? '') == $r->id ? 'selected' : '' }}>{{ $r->nama }}</option>
                @endforeach
            </select>
            @error('rombel_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label class="form-label">Mata Pelajaran</label>
            <select class="form-select @error('mapel_id') is-invalid @enderror" name="mapel_id">
                <option value="">--</option>
                @foreach ($daftarMapel as $m)
                    <option value="{{ $m->id }}" {{ old('mapel_id', $sesi->mapel_id ?? '') == $m->id ? 'selected' : '' }}>{{ $m->nama }}</option>
                @endforeach
            </select>
            @error('mapel_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label class="form-label">Tanggal</label>
            <input class="form-control @error('tanggal') is-invalid @enderror" type="date" name="tanggal"
                   min="{{ $ujian->tanggal_mulai->format('Y-m-d') }}" max="{{ $ujian->tanggal_selesai->format('Y-m-d') }}"
                   value="{{ old('tanggal', $sesi->tanggal ?? '') }}" />
            @error('tanggal')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label class="form-label">Ruang <small class="text-muted">(opsional)</small></label>
            <input class="form-control @error('ruang') is-invalid @enderror" type="text" name="ruang" placeholder="Lab 1" value="{{ old('ruang', $sesi->ruang ?? '') }}" />
            @error('ruang')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
</div>
<div class="row gx-3">
    <div class="col-md-3">
        <div class="form-group">
            <label class="form-label">Jam Mulai</label>
            <input class="form-control @error('jam_mulai') is-invalid @enderror" type="time" name="jam_mulai" value="{{ old('jam_mulai', isset($sesi) ? substr($sesi->jam_mulai, 0, 5) : '') }}" />
            @error('jam_mulai')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label class="form-label">Jam Selesai</label>
            <input class="form-control @error('jam_selesai') is-invalid @enderror" type="time" name="jam_selesai" value="{{ old('jam_selesai', isset($sesi) ? substr($sesi->jam_selesai, 0, 5) : '') }}" />
            @error('jam_selesai')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
</div>

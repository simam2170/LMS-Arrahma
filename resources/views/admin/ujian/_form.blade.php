@php
    // Saat tambah baru, pilih otomatis semester yang sedang aktif
    $semesterTerpilih = old('tahun_ajaran_id', $ujian->tahun_ajaran_id ?? optional($daftarTahun->firstWhere('aktif', true))->id);
@endphp

<div class="title title-xs title-wth-divider text-primary text-uppercase my-4"><span>Paket Ujian</span></div>
<div class="row gx-3">
    <div class="col-sm-6">
        <div class="form-group">
            <label class="form-label">Nama Ujian</label>
            <input class="form-control @error('nama') is-invalid @enderror" type="text" name="nama" placeholder="UTS Ganjil 2026/2027" value="{{ old('nama', $ujian->nama ?? '') }}" />
            @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
    <div class="col-sm-3">
        <div class="form-group">
            <label class="form-label">Jenis</label>
            <select class="form-select @error('jenis') is-invalid @enderror" name="jenis">
                @foreach (['UTS', 'UAS', 'Ujian Sekolah'] as $j)
                    <option value="{{ $j }}" {{ old('jenis', $ujian->jenis ?? 'UTS') == $j ? 'selected' : '' }}>{{ $j }}</option>
                @endforeach
            </select>
            @error('jenis')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
    <div class="col-sm-3">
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
<div class="row gx-3">
    <div class="col-sm-3">
        <div class="form-group">
            <label class="form-label">Tanggal Mulai</label>
            <input class="form-control @error('tanggal_mulai') is-invalid @enderror" type="date" name="tanggal_mulai" value="{{ old('tanggal_mulai', isset($ujian) ? $ujian->tanggal_mulai->format('Y-m-d') : '') }}" />
            @error('tanggal_mulai')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
    <div class="col-sm-3">
        <div class="form-group">
            <label class="form-label">Tanggal Selesai</label>
            <input class="form-control @error('tanggal_selesai') is-invalid @enderror" type="date" name="tanggal_selesai" value="{{ old('tanggal_selesai', isset($ujian) ? $ujian->tanggal_selesai->format('Y-m-d') : '') }}" />
            @error('tanggal_selesai')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
</div>

<div class="d-flex justify-content-end mt-4">
    <a href="{{ route('admin.ujian.index') }}" class="btn btn-secondary me-2">Batal</a>
    <button type="submit" class="btn btn-primary">Simpan</button>
</div>

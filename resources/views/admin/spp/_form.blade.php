@php
    $tahunTerpilih = old('tahun_ajaran_id', $spp->tahun_ajaran_id ?? optional($daftarTahun->firstWhere('aktif', true))->id);
@endphp

<div class="title title-xs title-wth-divider text-primary text-uppercase my-4"><span>Informasi Sesi Penagihan SPP</span></div>
<div class="row gx-3">
    <div class="col-sm-6">
        <div class="form-group">
            <label class="form-label">Judul Sesi</label>
            <input class="form-control @error('judul') is-invalid @enderror" type="text" name="judul" placeholder="SPP Januari 2027" value="{{ old('judul', $spp->judul ?? '') }}" />
            @error('judul')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
    <div class="col-sm-3">
        <div class="form-group">
            <label class="form-label">Bulan</label>
            <select class="form-select @error('bulan') is-invalid @enderror" name="bulan">
                @foreach (\App\Models\SesiSpp::BULAN as $no => $namaBulan)
                    <option value="{{ $no }}" {{ old('bulan', $spp->bulan ?? now()->month) == $no ? 'selected' : '' }}>{{ $namaBulan }}</option>
                @endforeach
            </select>
            @error('bulan')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
    <div class="col-sm-3">
        <div class="form-group">
            <label class="form-label">Tahun</label>
            <input class="form-control @error('tahun') is-invalid @enderror" type="number" name="tahun" min="2020" max="2100" value="{{ old('tahun', $spp->tahun ?? now()->year) }}" />
            @error('tahun')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
</div>

<div class="row gx-3">
    <div class="col-sm-4">
        <div class="form-group">
            <label class="form-label">Tahun Ajaran</label>
            <select class="form-select @error('tahun_ajaran_id') is-invalid @enderror" name="tahun_ajaran_id">
                <option value="">--</option>
                @foreach ($daftarTahun as $t)
                    <option value="{{ $t->id }}" {{ $tahunTerpilih == $t->id ? 'selected' : '' }}>{{ $t->nama }} - {{ $t->semester }}{{ $t->aktif ? ' (aktif)' : '' }}</option>
                @endforeach
            </select>
            @error('tahun_ajaran_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
    <div class="col-sm-4">
        <div class="form-group">
            <label class="form-label">Target Rombel <small class="text-muted">(kosongkan = semua siswa)</small></label>
            <select class="form-select @error('kelas_id') is-invalid @enderror" name="kelas_id" {{ isset($spp) ? 'disabled' : '' }}>
                <option value="">Semua Rombel</option>
                @foreach ($daftarRombel as $r)
                    <option value="{{ $r->id }}" {{ old('kelas_id', $spp->kelas_id ?? '') == $r->id ? 'selected' : '' }}>{{ $r->nama }}</option>
                @endforeach
            </select>
            @if (isset($spp))
                <input type="hidden" name="kelas_id" value="{{ $spp->kelas_id }}">
            @endif
            @error('kelas_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
    <div class="col-sm-4">
        <div class="form-group">
            <label class="form-label">Status Sesi</label>
            <select class="form-select @error('status') is-invalid @enderror" name="status">
                <option value="aktif" {{ old('status', $spp->status ?? 'aktif') === 'aktif' ? 'selected' : '' }}>Aktif (Dibuka untuk Siswa)</option>
                <option value="tutup" {{ old('status', $spp->status ?? 'aktif') === 'tutup' ? 'selected' : '' }}>Ditutup</option>
            </select>
            @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
</div>

<div class="row gx-3">
    <div class="col-sm-6">
        <div class="form-group">
            <label class="form-label">Nominal (Rp)</label>
            <input class="form-control @error('nominal') is-invalid @enderror" type="number" name="nominal" min="1000" step="1000" placeholder="350000" value="{{ old('nominal', $spp->nominal ?? 350000) }}" />
            @error('nominal')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
    <div class="col-sm-6">
        <div class="form-group">
            <label class="form-label">Jatuh Tempo</label>
            <input class="form-control @error('jatuh_tempo') is-invalid @enderror" type="date" name="jatuh_tempo" value="{{ old('jatuh_tempo', isset($spp) ? $spp->jatuh_tempo->format('Y-m-d') : now()->endOfMonth()->format('Y-m-d')) }}" />
            @error('jatuh_tempo')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
</div>

<div class="row gx-3">
    <div class="col-sm-12">
        <div class="form-group">
            <label class="form-label">Keterangan <small class="text-muted">(opsional)</small></label>
            <textarea class="form-control @error('keterangan') is-invalid @enderror" rows="3" name="keterangan" placeholder="Catatan untuk siswa terkait pembayaran SPP ini">{{ old('keterangan', $spp->keterangan ?? '') }}</textarea>
            @error('keterangan')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
</div>

<div class="d-flex justify-content-end mt-4">
    <a href="{{ route('admin.spp.index') }}" class="btn btn-secondary me-2">Batal</a>
    <button type="submit" class="btn btn-primary">Simpan</button>
</div>

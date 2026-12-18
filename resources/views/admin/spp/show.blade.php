@extends('layouts.admin.app')

@section('title', 'Detail & Verifikasi: ' . $spp->judul)

@section('content')
    <!-- Page Header -->
    <div class="hk-pg-header pt-7">
        <div class="d-flex flex-wrap justify-content-between flex-1">
            <div class="mb-lg-0 mb-2 me-8">
                <h1 class="pg-title">{{ $spp->judul }}</h1>
                <p>Periode {{ $spp->periode_label }} &middot; Target: {{ $spp->kelas->nama ?? 'Semua Rombel' }} &middot; Nominal Rp {{ number_format($spp->nominal, 0, ',', '.') }} &middot; Jatuh tempo {{ $spp->jatuh_tempo->format('d M Y') }}</p>
            </div>
            <div class="pg-header-action-wrap">
                <a href="{{ route('admin.spp.index') }}" class="btn btn-outline-light">Kembali</a>
            </div>
        </div>
    </div>
    <!-- /Page Header -->

    <!-- Page Body -->
    <div class="hk-pg-body">
        @include('layouts.admin.alert')

        @if ($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif

        <div class="row mb-3">
            <div class="col-xl-4 col-sm-6 mb-3">
                <div class="card card-border mb-0 h-100">
                    <div class="card-body">
                        <span class="d-block fw-medium fs-7">Total Siswa</span>
                        <span class="d-block fs-4 fw-medium text-dark mb-0">{{ $rekap['total'] }}</span>
                    </div>
                </div>
            </div>
            <div class="col-xl-4 col-sm-6 mb-3">
                <div class="card card-border mb-0 h-100">
                    <div class="card-body">
                        <span class="d-block fw-medium fs-7">Belum Dibayar</span>
                        <span class="d-block fs-4 fw-medium text-danger mb-0">{{ $rekap['belum_dibayar'] }}</span>
                    </div>
                </div>
            </div>
            <div class="col-xl-4 col-sm-6 mb-3">
                <div class="card card-border mb-0 h-100">
                    <div class="card-body">
                        <span class="d-block fw-medium fs-7">Lunas (Terkumpul)</span>
                        <span class="d-block fs-4 fw-medium text-success mb-0">{{ $rekap['lunas'] }} (Rp {{ number_format($rekap['nominal_lunas'], 0, ',', '.') }})</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="card card-border">
            <div class="card-header card-header-action">
                <h6>Rekap Pembayaran Siswa
                    <span class="badge badge-sm badge-light ms-1">{{ $tagihans->count() }}</span>
                </h6>
            </div>
            <div class="card-body">
                <form method="GET" class="row g-2 align-items-end mb-4">
                    <div class="col-md-3">
                        <label class="form-label">Status Pembayaran</label>
                        <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="">Semua Status</option>
                            @foreach (\App\Models\Tagihan::STATUS_LABELS as $kode => $label)
                                <option value="{{ $kode }}" {{ $statusFilter === $kode ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Rombel</label>
                        <select name="kelas_id" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="">Semua Rombel</option>
                            @foreach ($daftarRombel as $r)
                                <option value="{{ $r->id }}" {{ $kelasFilter == $r->id ? 'selected' : '' }}>{{ $r->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Cari Siswa (Nama / NISN / NIS)</label>
                        <input type="text" name="q" class="form-control form-control-sm" value="{{ $cari }}" placeholder="Ketik nama atau NISN...">
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-sm btn-primary w-100">Filter</button>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Siswa</th>
                                <th>Rombel</th>
                                <th>Nominal</th>
                                <th>Virtual Account / Metode</th>
                                <th>Status</th>
                                <th>Bukti</th>
                                <th>Verifikasi Admin</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($tagihans as $t)
                                @php $p = $t->pembayaranTerbaru; @endphp
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        <span class="d-block text-high-em fw-medium">{{ $t->siswa->nama ?? '-' }}</span>
                                        <small class="text-muted">NISN: {{ $t->siswa->nisn ?? '-' }}</small>
                                    </td>
                                    <td>{{ $t->siswa->kelas->nama ?? '-' }}</td>
                                    <td>Rp {{ number_format($t->nominal, 0, ',', '.') }}</td>
                                    <td>
                                        @if ($p)
                                            <span class="d-block">{{ strtoupper($p->bank ?? $p->metode) }}</span>
                                            @if ($p->va_number)
                                                <small class="text-muted">VA: <strong>{{ $p->va_number }}</strong></small>
                                            @endif
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($t->status === \App\Models\Tagihan::STATUS_LUNAS)
                                            <span class="badge badge-soft-success">Lunas</span>
                                        @else
                                            <span class="badge badge-soft-danger">Belum Dibayar</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($p && $p->bukti)
                                            <a href="{{ route('admin.spp.bukti', $p) }}" target="_blank" class="btn btn-sm btn-outline-light">Lihat Bukti</a>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($t->status === \App\Models\Tagihan::STATUS_BELUM_DIBAYAR)
                                            <form method="POST" action="{{ route('admin.spp.verifikasi', $t) }}" onsubmit="return confirm('Tandai tagihan ini sebagai Lunas?')">
                                                @csrf
                                                <input type="hidden" name="keputusan" value="setujui">
                                                <input type="hidden" name="catatan_admin" value="Disetujui oleh admin.">
                                                <button type="submit" class="btn btn-sm btn-outline-light">Tandai Lunas</button>
                                            </form>
                                        @else
                                            <div class="d-flex align-items-center gap-2">
                                                <small class="text-muted">{{ $p?->dibayar_pada?->format('d M Y H:i') ?? 'Lunas' }}</small>
                                                <form method="POST" action="{{ route('admin.spp.verifikasi', $t) }}" onsubmit="return confirm('Batalkan status lunas dan kembalikan ke Belum Dibayar?')">
                                                    @csrf
                                                    <input type="hidden" name="keputusan" value="tolak">
                                                    <input type="hidden" name="catatan_admin" value="Pembayaran dibatalkan admin, silakan unggah bukti ulang.">
                                                    <button type="submit" class="btn btn-sm btn-outline-danger">Tolak</button>
                                                </form>
                                            </div>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-4">Tidak ada data siswa yang cocok dengan filter.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <!-- /Page Body -->
@endsection

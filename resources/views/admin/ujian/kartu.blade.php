@extends('layouts.admin.app')

@section('title', 'Kartu & Token Ujian')

@push('styles')
    <style>
        @media print {
            .hk-navbar, .hk-menu, .hk-footer, .hk-pg-header, .no-print, #hk_menu_backdrop { display: none !important; }
            .hk-pg-wrapper { padding: 0 !important; margin: 0 !important; }
            .kartu { break-inside: avoid; page-break-inside: avoid; }
        }
    </style>
@endpush

@section('content')
    <!-- Page Header -->
    <div class="hk-pg-header pt-7">
        <div class="d-flex flex-wrap justify-content-between flex-1">
            <div class="mb-lg-0 mb-2 me-8">
                <h1 class="pg-title">Kartu &amp; Token Ujian</h1>
                <p>Pilih paket ujian dan rombel, lalu cetak kartu ujian untuk semua siswa di kelas itu.</p>
            </div>
        </div>
    </div>
    <!-- /Page Header -->

    <!-- Page Body -->
    <div class="hk-pg-body">
        <div class="card card-border mb-3 no-print">
            <div class="card-body">
                <form method="GET" class="d-flex flex-wrap align-items-end">
                    <div class="me-3 mb-2">
                        <label class="form-label">Paket Ujian</label>
                        <select name="ujian_id" class="form-select">
                            <option value="">--</option>
                            @foreach ($daftarUjian as $u)
                                <option value="{{ $u->id }}" {{ request('ujian_id') == $u->id ? 'selected' : '' }}>{{ $u->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="me-3 mb-2">
                        <label class="form-label">Rombel</label>
                        <select name="rombel_id" class="form-select">
                            <option value="">--</option>
                            @foreach ($daftarRombel as $r)
                                <option value="{{ $r->id }}" {{ request('rombel_id') == $r->id ? 'selected' : '' }}>{{ $r->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-2">
                        <button type="submit" class="btn btn-primary">Tampilkan</button>
                        @if ($daftarSesi->isNotEmpty() && $daftarSiswa->isNotEmpty())
                            <button type="button" class="btn btn-outline-light ms-2" onclick="window.print()">Cetak Kartu</button>
                        @endif
                    </div>
                </form>
            </div>
        </div>

        @if ($ujian && $rombel)
            @if ($daftarSesi->isEmpty())
                <div class="alert alert-warning no-print">Belum ada jadwal ujian untuk {{ $rombel->nama }} di paket ini. Isi dulu lewat Kelola Jadwal.</div>
            @elseif ($daftarSiswa->isEmpty())
                <div class="alert alert-warning no-print">Belum ada siswa di rombel {{ $rombel->nama }}.</div>
            @else
                @if ($daftarSesi->whereNull('token')->isNotEmpty())
                    <div class="alert alert-warning no-print">Sebagian sesi belum punya token. Buat dulu lewat Kelola Jadwal &gt; Buat Semua Token.</div>
                @endif

                <div class="row">
                    @foreach ($daftarSiswa as $siswa)
                        <div class="col-lg-6 mb-3 kartu">
                            <div class="card card-border h-100">
                                <div class="card-header">
                                    <h6 class="mb-0">KARTU UJIAN &mdash; {{ $ujian->nama }}</h6>
                                </div>
                                <div class="card-body">
                                    <table class="table table-borderless table-sm mb-3">
                                        <tr><td style="width: 90px;">Nama</td><td>: <strong>{{ $siswa->user->name }}</strong></td></tr>
                                        <tr><td>NIS</td><td>: {{ $siswa->nis ?? '-' }}</td></tr>
                                        <tr><td>Kelas</td><td>: {{ $rombel->nama }}</td></tr>
                                        <tr><td>Login</td><td>: {{ $siswa->user->email }}</td></tr>
                                    </table>

                                    <table class="table table-sm table-bordered mb-0">
                                        <thead>
                                            <tr>
                                                <th>Tanggal</th>
                                                <th>Jam</th>
                                                <th>Mata Pelajaran</th>
                                                <th>Ruang</th>
                                                <th>Token</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($daftarSesi as $sesi)
                                                <tr>
                                                    <td>{{ $sesi->tanggal_label }}</td>
                                                    <td>{{ substr($sesi->jam_mulai, 0, 5) }} - {{ substr($sesi->jam_selesai, 0, 5) }}</td>
                                                    <td>{{ $sesi->mapel->nama }}</td>
                                                    <td>{{ $sesi->ruang ?? '-' }}</td>
                                                    <td><strong>{{ $sesi->token ?? '-' }}</strong></td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        @endif
    </div>
    <!-- /Page Body -->
@endsection

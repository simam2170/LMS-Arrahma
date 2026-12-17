@extends('layouts.admin.app')

@section('title', 'Dashboard')

@section('content')
    <!-- Page Header -->
    <div class="hk-pg-header pt-7">
        <div class="d-flex flex-wrap justify-content-between flex-1">
            <div class="mb-lg-0 mb-2 me-8">
                <h1 class="pg-title">Dashboard Admin</h1>
                <p>Ringkasan data Sistem LMS Sekolah</p>
            </div>
        </div>
    </div>

    <!-- Page Body -->
    <div class="hk-pg-body">
        <div class="row">
            @foreach ([
                'Total Siswa'          => $stats['siswa'],
                'Total Guru'           => $stats['guru'],
                'Total Rombel'         => $stats['rombel'],
                'Pengumuman Terbit'    => $stats['pengumuman'],
            ] as $label => $jumlah)
                <div class="col-xl-3 col-sm-6 mb-3">
                    <div class="card card-border mb-0 h-100">
                        <div class="card-body">
                            <span class="d-block fw-medium fs-7">{{ $label }}</span>
                            <span class="d-block fs-4 fw-medium text-dark mb-0">{{ $jumlah }}</span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="row">
            <div class="col-12 mb-3">
                <div class="card card-border mb-0">
                    <div class="card-header card-header-action">
                        <h6>Pengumuman Terbaru</h6>
                        <div class="card-action-wrap">
                            <a href="{{ route('admin.pengumuman.index') }}" class="btn btn-sm btn-outline-light">Kelola</a>
                        </div>
                    </div>
                    <div class="card-body">
                        @forelse ($pengumumanTerbaru as $p)
                            <div class="d-flex justify-content-between align-items-center py-2 {{ ! $loop->last ? 'border-bottom' : '' }}">
                                <div>
                                    <span class="d-block text-high-em">{{ $p->judul }}</span>
                                    <span class="fs-7 text-muted">{{ $p->kategori }} &middot; {{ $p->created_at->format('d M Y') }}</span>
                                </div>
                                <span class="badge {{ $p->status == 'Terbit' ? 'badge-soft-success' : 'badge-soft-secondary' }}">{{ $p->status }}</span>
                            </div>
                        @empty
                            <span class="text-muted">Belum ada pengumuman.</span>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

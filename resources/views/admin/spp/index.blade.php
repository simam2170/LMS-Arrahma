@extends('layouts.admin.app')

@section('title', 'Sesi & Pembayaran SPP')

@push('styles')
    <!-- Data Table CSS -->
    <link href="{{ asset('assets/jampack/vendors/datatables.net-bs5/css/dataTables.bootstrap5.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/jampack/vendors/datatables.net-responsive-bs5/css/responsive.bootstrap5.min.css') }}" rel="stylesheet" type="text/css" />
@endpush

@section('content')
    <!-- Page Header -->
    <div class="hk-pg-header pt-7">
        <div class="d-flex flex-wrap justify-content-between flex-1">
            <div class="mb-lg-0 mb-2 me-8">
                <h1 class="pg-title">Sesi &amp; Pembayaran SPP</h1>
                <p>Buka sesi penagihan SPP, pantau siswa yang sudah bayar maupun belum bayar per sesi, serta verifikasi pembayaran Midtrans VA.</p>
            </div>
        </div>
    </div>
    <!-- /Page Header -->

    <!-- Page Body -->
    <div class="hk-pg-body">
        @include('layouts.admin.alert')

        <div class="row mb-3">
            <div class="col-xl-6 col-sm-6 mb-3">
                <div class="card card-border mb-0 h-100">
                    <div class="card-body">
                        <span class="d-block fw-medium fs-7">Belum Dibayar</span>
                        <span class="d-block fs-4 fw-medium text-danger mb-0">{{ $totalBelum }} tagihan</span>
                    </div>
                </div>
            </div>
            <div class="col-xl-6 col-sm-6 mb-3">
                <div class="card card-border mb-0 h-100">
                    <div class="card-body">
                        <span class="d-block fw-medium fs-7">Lunas</span>
                        <span class="d-block fs-4 fw-medium text-success mb-0">{{ $totalLunas }} tagihan</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12 mb-md-4 mb-3">
                <div class="card card-border mb-0 h-100">
                    <div class="card-header card-header-action">
                        <h6>Daftar Sesi Penagihan SPP
                            <span class="badge badge-sm badge-light ms-1">{{ $daftar->count() }}</span>
                        </h6>
                        <div class="card-action-wrap">
                            <a href="{{ route('admin.spp.create') }}" class="btn btn-sm btn-primary ms-3">
                                <span><span class="icon"><span class="feather-icon"><i data-feather="plus"></i></span></span><span class="btn-text">Buka Sesi SPP</span></span>
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="contact-list-view">
                            <table id="datable_1" class="table nowrap w-100 mb-5">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Judul Sesi</th>
                                        <th>Periode</th>
                                        <th>Target Kelas</th>
                                        <th>Nominal</th>
                                        <th>Jatuh Tempo</th>
                                        <th>Rekap Pembayaran</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($daftar as $item)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td><a href="{{ route('admin.spp.show', $item) }}" class="d-block text-high-em fw-medium">{{ $item->judul }}</a></td>
                                            <td>{{ $item->periode_label }}</td>
                                            <td>{{ $item->kelas->nama ?? 'Semua Rombel' }}</td>
                                            <td>Rp {{ number_format($item->nominal, 0, ',', '.') }}</td>
                                            <td>{{ $item->jatuh_tempo->format('d M Y') }}</td>
                                            <td>
                                                <span class="badge badge-soft-success me-1">Lunas: {{ $item->lunas_count }}</span>
                                                <span class="badge badge-soft-danger">Belum: {{ $item->belum_count }}</span>
                                            </td>
                                            <td>
                                                <span class="badge {{ $item->status === 'aktif' ? 'badge-soft-success' : 'badge-soft-secondary' }}">
                                                    {{ $item->status === 'aktif' ? 'Aktif' : 'Ditutup' }}
                                                </span>
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <a href="{{ route('admin.spp.show', $item) }}" class="btn btn-sm btn-outline-light me-2">Detail &amp; Verifikasi</a>
                                                    <form method="POST" action="{{ route('admin.spp.toggle-status', $item) }}" class="me-2">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit" class="btn btn-sm btn-outline-light">{{ $item->status === 'aktif' ? 'Tutup' : 'Buka' }}</button>
                                                    </form>
                                                    <a class="btn btn-icon btn-flush-dark btn-rounded flush-soft-hover" data-bs-toggle="tooltip" data-placement="top" title="Edit" href="{{ route('admin.spp.edit', $item) }}"><span class="icon"><span class="feather-icon"><i data-feather="edit"></i></span></span></a>
                                                    <form method="POST" action="{{ route('admin.spp.destroy', $item) }}" onsubmit="return confirm('Hapus sesi SPP ini beserta seluruh tagihan yang belum dibayar?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-icon btn-flush-dark btn-rounded flush-soft-hover" data-bs-toggle="tooltip" data-placement="top" title="Hapus"><span class="icon"><span class="feather-icon"><i data-feather="trash"></i></span></span></button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /Page Body -->
@endsection

@push('scripts')
    <!-- Data Table JS -->
    <script src="{{ asset('assets/jampack/vendors/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/jampack/vendors/datatables.net-bs5/js/dataTables.bootstrap5.min.js') }}"></script>
    <script>
        $(function () {
            $('#datable_1').DataTable({
                scrollX: true,
                autoWidth: false,
                language: {
                    search: '',
                    searchPlaceholder: 'Cari...',
                    lengthMenu: '_MENU_ data',
                    info: 'Menampilkan _START_ - _END_ dari _TOTAL_ data',
                    emptyTable: 'Belum ada sesi penagihan SPP.',
                    zeroRecords: 'Data tidak ditemukan.'
                },
                columnDefs: [{ orderable: false, targets: -1 }]
            });
        });
    </script>
@endpush

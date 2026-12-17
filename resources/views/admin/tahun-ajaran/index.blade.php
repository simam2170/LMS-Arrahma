@extends('layouts.admin.app')

@section('title', 'Tahun Ajaran & Semester')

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
                <h1 class="pg-title">Tahun Ajaran &amp; Semester</h1>
                <p>Atur siklus tahun akademik. Hanya satu semester yang boleh aktif.</p>
            </div>
        </div>
    </div>
    <!-- /Page Header -->

    <!-- Page Body -->
    <div class="hk-pg-body">
        @include('layouts.admin.alert')

        <div class="row">
            <div class="col-md-12 mb-md-4 mb-3">
                <div class="card card-border mb-0 h-100">
                    <div class="card-header card-header-action">
                        <h6>Daftar Tahun Ajaran
                            <span class="badge badge-sm badge-light ms-1">{{ $daftar->count() }}</span>
                        </h6>
                        <div class="card-action-wrap">
                            <a href="{{ route('admin.tahun-ajaran.create') }}" class="btn btn-sm btn-primary ms-3">
                                <span><span class="icon"><span class="feather-icon"><i data-feather="plus"></i></span></span><span class="btn-text">Tambah</span></span>
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="contact-list-view">
                            <table id="datable_1" class="table nowrap w-100 mb-5">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Tahun Ajaran</th>
                                        <th>Semester</th>
                                        <th>Periode</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($daftar as $item)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td><span class="d-block text-high-em">{{ $item->nama }}</span></td>
                                            <td>{{ $item->semester }}</td>
                                            <td>{{ $item->tanggal_mulai->format('d M Y') }} - {{ $item->tanggal_selesai->format('d M Y') }}</td>
                                            <td>
                                                @if ($item->aktif)
                                                    <span class="badge badge-soft-success my-1 me-2">Aktif</span>
                                                @else
                                                    <span class="badge badge-soft-secondary my-1 me-2">Tidak aktif</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    @unless ($item->aktif)
                                                        <form method="POST" action="{{ route('admin.tahun-ajaran.aktifkan', $item) }}" class="me-2">
                                                            @csrf
                                                            @method('PATCH')
                                                            <button type="submit" class="btn btn-sm btn-outline-light">Aktifkan</button>
                                                        </form>
                                                    @endunless
                                                    <a class="btn btn-icon btn-flush-dark btn-rounded flush-soft-hover" data-bs-toggle="tooltip" data-placement="top" title="" data-bs-original-title="Edit" href="{{ route('admin.tahun-ajaran.edit', $item) }}"><span class="icon"><span class="feather-icon"><i data-feather="edit"></i></span></span></a>
                                                    <form method="POST" action="{{ route('admin.tahun-ajaran.destroy', $item) }}" onsubmit="return confirm('Hapus data ini?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-icon btn-flush-dark btn-rounded flush-soft-hover" data-bs-toggle="tooltip" data-placement="top" title="" data-bs-original-title="Hapus"><span class="icon"><span class="feather-icon"><i data-feather="trash"></i></span></span></button>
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
                    emptyTable: 'Belum ada data tahun ajaran.',
                    zeroRecords: 'Data tidak ditemukan.'
                },
                columnDefs: [{ orderable: false, targets: -1 }]
            });
        });
    </script>
@endpush

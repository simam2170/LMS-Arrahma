@extends('layouts.admin.app')

@section('title', 'Data Siswa')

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
                <h1 class="pg-title">Data Siswa</h1>
                <p>Kelola data siswa dan penempatannya ke rombel. Setiap siswa otomatis mendapat akun untuk login.</p>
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
                        <h6>Daftar Siswa
                            <span class="badge badge-sm badge-light ms-1">{{ $daftar->count() }}</span>
                        </h6>
                        <div class="card-action-wrap">
                            <a href="{{ route('admin.siswa.create') }}" class="btn btn-sm btn-primary ms-3">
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
                                        <th>Nama</th>
                                        <th>NIS</th>
                                        <th>Rombel</th>
                                        <th>Email</th>
                                        <th>Jenis Kelamin</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($daftar as $item)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>
                                                <div class="media align-items-center">
                                                    <div class="media-head me-2">
                                                        <div class="avatar avatar-xs avatar-soft-info avatar-rounded">
                                                            <span class="initial-wrap">{{ strtoupper(substr($item->user->name, 0, 1)) }}</span>
                                                        </div>
                                                    </div>
                                                    <div class="media-body">
                                                        <span class="d-block text-high-em">{{ $item->user->name }}</span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>{{ $item->nis ?? '-' }}</td>
                                            <td>
                                                @if ($item->rombel)
                                                    <span class="badge badge-soft-primary my-1 me-2">{{ $item->rombel->nama }}</span>
                                                @else
                                                    <span class="badge badge-soft-secondary my-1 me-2">Belum ditempatkan</span>
                                                @endif
                                            </td>
                                            <td class="text-truncate">{{ $item->user->email }}</td>
                                            <td>{{ $item->jenis_kelamin == 'L' ? 'Laki-laki' : ($item->jenis_kelamin == 'P' ? 'Perempuan' : '-') }}</td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <a class="btn btn-icon btn-flush-dark btn-rounded flush-soft-hover" data-bs-toggle="tooltip" data-placement="top" title="" data-bs-original-title="Edit" href="{{ route('admin.siswa.edit', $item) }}"><span class="icon"><span class="feather-icon"><i data-feather="edit"></i></span></span></a>
                                                    <form method="POST" action="{{ route('admin.siswa.destroy', $item) }}" onsubmit="return confirm('Hapus siswa ini beserta akun loginnya?')">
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
                    emptyTable: 'Belum ada data siswa.',
                    zeroRecords: 'Data tidak ditemukan.'
                },
                columnDefs: [{ orderable: false, targets: -1 }]
            });
        });
    </script>
@endpush

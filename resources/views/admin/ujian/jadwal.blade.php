@extends('layouts.admin.app')

@section('title', 'Jadwal ' . $ujian->nama)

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
                <h1 class="pg-title">Jadwal {{ $ujian->nama }}</h1>
                <p>{{ $ujian->jenis }} &middot; {{ $ujian->tahunAjaran->nama }} {{ $ujian->tahunAjaran->semester }} &middot;
                    {{ $ujian->tanggal_mulai->format('d M Y') }} - {{ $ujian->tanggal_selesai->format('d M Y') }}</p>
            </div>
            <div class="pg-header-action-wrap">
                <a href="{{ route('admin.ujian.index') }}" class="btn btn-outline-light">Kembali</a>
            </div>
        </div>
    </div>
    <!-- /Page Header -->

    <!-- Page Body -->
    <div class="hk-pg-body">
        @include('layouts.admin.alert')

        <!-- Tambah sesi -->
        <div class="card card-border mb-3">
            <div class="card-header"><h6>Tambah Sesi Ujian</h6></div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.ujian.jadwal.store', $ujian) }}">
                    @csrf
                    @include('admin.ujian._form_sesi', ['sesi' => null])
                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary">Tambah Sesi</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Daftar sesi -->
        <div class="row">
            <div class="col-md-12 mb-md-4 mb-3">
                <div class="card card-border mb-0 h-100">
                    <div class="card-header card-header-action">
                        <h6>Daftar Sesi
                            <span class="badge badge-sm badge-light ms-1">{{ $daftar->count() }}</span>
                        </h6>
                        <div class="card-action-wrap">
                            <form method="POST" action="{{ route('admin.ujian.jadwal.token-semua', $ujian) }}" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-light">Buat Semua Token</button>
                            </form>
                            <a href="{{ route('admin.ujian.token', ['ujian_id' => $ujian->id]) }}" class="btn btn-sm btn-primary ms-3">Kartu Ujian</a>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="contact-list-view">
                            <table id="datable_1" class="table nowrap w-100 mb-5">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Tanggal</th>
                                        <th>Jam</th>
                                        <th>Rombel</th>
                                        <th>Mata Pelajaran</th>
                                        <th>Ruang</th>
                                        <th>Token</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($daftar as $item)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td><span class="d-block text-high-em">{{ $item->tanggal_label }}</span></td>
                                            <td>{{ substr($item->jam_mulai, 0, 5) }} - {{ substr($item->jam_selesai, 0, 5) }}</td>
                                            <td>{{ $item->rombel->nama }}</td>
                                            <td>{{ $item->mapel->nama }}</td>
                                            <td>{{ $item->ruang ?? '-' }}</td>
                                            <td>
                                                @if ($item->token)
                                                    <span class="badge badge-soft-success my-1 me-2">{{ $item->token }}</span>
                                                @else
                                                    <span class="badge badge-soft-secondary my-1 me-2">Belum ada</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <form method="POST" action="{{ route('admin.ujian.jadwal.token', $item) }}" class="me-2">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit" class="btn btn-sm btn-outline-light">{{ $item->token ? 'Ganti Token' : 'Buat Token' }}</button>
                                                    </form>
                                                    <a class="btn btn-icon btn-flush-dark btn-rounded flush-soft-hover" data-bs-toggle="tooltip" data-placement="top" title="" data-bs-original-title="Edit" href="{{ route('admin.ujian.jadwal.edit', $item) }}"><span class="icon"><span class="feather-icon"><i data-feather="edit"></i></span></span></a>
                                                    <form method="POST" action="{{ route('admin.ujian.jadwal.destroy', $item) }}" onsubmit="return confirm('Hapus sesi ujian ini?')">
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
                    emptyTable: 'Belum ada sesi ujian.',
                    zeroRecords: 'Data tidak ditemukan.'
                },
                columnDefs: [{ orderable: false, targets: -1 }]
            });
        });
    </script>
@endpush

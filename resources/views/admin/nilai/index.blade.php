@extends('layouts.admin.app')

@section('title', 'Nilai per Semester')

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
                <h1 class="pg-title">Nilai per Semester</h1>
                <p>Nilai tugas, UTS, dan UAS per siswa. Nilai akhir dihitung otomatis: tugas 30%, UTS 30%, UAS 40%.</p>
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
                        <h6>Daftar Nilai
                            <span class="badge badge-sm badge-light ms-1">{{ $daftar->count() }}</span>
                        </h6>
                        <div class="card-action-wrap">
                            <a href="{{ route('admin.impor.index') }}" class="btn btn-sm btn-outline-light">Impor Excel</a>
                            <a href="{{ route('admin.nilai.create') }}" class="btn btn-sm btn-primary ms-3">
                                <span><span class="icon"><span class="feather-icon"><i data-feather="plus"></i></span></span><span class="btn-text">Tambah</span></span>
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <form method="GET" class="d-flex flex-wrap align-items-center mb-4">
                            <label class="form-label mb-0 me-2">Semester</label>
                            <select name="tahun_ajaran_id" class="form-select w-auto me-4" onchange="this.form.submit()">
                                <option value="">Semua semester</option>
                                @foreach ($daftarTahun as $t)
                                    <option value="{{ $t->id }}" {{ $tahunId == $t->id ? 'selected' : '' }}>{{ $t->nama }} - {{ $t->semester }}{{ $t->aktif ? ' (aktif)' : '' }}</option>
                                @endforeach
                            </select>
                            <label class="form-label mb-0 me-2">Kelas</label>
                            <select name="rombel_id" class="form-select w-auto" onchange="this.form.submit()">
                                <option value="">Semua kelas</option>
                                @foreach ($daftarRombel as $r)
                                    <option value="{{ $r->id }}" {{ request('rombel_id') == $r->id ? 'selected' : '' }}>{{ $r->nama }}</option>
                                @endforeach
                            </select>
                        </form>
                        <div class="contact-list-view">
                            <table id="datable_1" class="table nowrap w-100 mb-5">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                            <th>Siswa</th>
                                            <th>NIS</th>
                                            <th>Rombel</th>
                                            <th>Mata Pelajaran</th>
                                            <th>Semester</th>
                                            <th>Tugas</th>
                                            <th>UTS</th>
                                            <th>UAS</th>
                                            <th>Akhir</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($daftar as $item)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td><span class="d-block text-high-em">{{ $item->siswa->user->name }}</span></td>
                                            <td>{{ $item->siswa->nis ?? '-' }}</td>
                                            <td>{{ $item->siswa->rombel->nama ?? '-' }}</td>
                                            <td>{{ $item->mapel->nama }}</td>
                                            <td>{{ $item->tahunAjaran->nama }} {{ $item->tahunAjaran->semester }}</td>
                                            <td>{{ number_format($item->tugas, 2) }}</td>
                                            <td>{{ number_format($item->uts, 2) }}</td>
                                            <td>{{ number_format($item->uas, 2) }}</td>
                                            <td><span class="d-block text-high-em">{{ number_format($item->akhir, 2) }}</span></td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <a class="btn btn-icon btn-flush-dark btn-rounded flush-soft-hover" data-bs-toggle="tooltip" data-placement="top" title="" data-bs-original-title="Edit" href="{{ route('admin.nilai.edit', $item) }}"><span class="icon"><span class="feather-icon"><i data-feather="edit"></i></span></span></a>
                                                    <form method="POST" action="{{ route('admin.nilai.destroy', $item) }}" onsubmit="return confirm('Hapus data nilai ini?')">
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
                    emptyTable: 'Belum ada data nilai.',
                    zeroRecords: 'Data tidak ditemukan.'
                },
                columnDefs: [{ orderable: false, targets: -1 }]
            });
        });
    </script>
@endpush

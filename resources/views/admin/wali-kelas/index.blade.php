@extends('layouts.admin.app')

@section('title', 'Penunjukan Wali Kelas')

@section('content')
    <!-- Page Header -->
    <div class="hk-pg-header pt-7">
        <div class="d-flex flex-wrap justify-content-between flex-1">
            <div class="mb-lg-0 mb-2 me-8">
                <h1 class="pg-title">Penunjukan Wali Kelas</h1>
                <p>Tunjuk guru sebagai wali kelas untuk setiap rombel. Satu guru hanya boleh menjadi wali satu rombel dalam semester yang sama.</p>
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

        <div class="card card-border">
            <div class="card-header card-header-action">
                <h6>Daftar Rombel
                    <span class="badge badge-sm badge-light ms-1">{{ $daftar->count() }}</span>
                </h6>
                <div class="card-action-wrap">
                    <form method="GET" class="d-flex align-items-center">
                        <label class="form-label mb-0 me-2">Semester</label>
                        <select name="tahun_ajaran_id" class="form-select form-select-sm w-auto" onchange="this.form.submit()">
                            <option value="">Semua semester</option>
                            @foreach ($daftarTahun as $t)
                                <option value="{{ $t->id }}" {{ $tahunId == $t->id ? 'selected' : '' }}>{{ $t->nama }} - {{ $t->semester }}{{ $t->aktif ? ' (aktif)' : '' }}</option>
                            @endforeach
                        </select>
                    </form>
                </div>
            </div>
            <div class="card-body">
                @if ($daftarGuru->isEmpty())
                    <div class="alert alert-warning">Belum ada data guru. Tambahkan dulu di menu Pengguna &gt; Data Guru.</div>
                @endif

                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Rombel</th>
                                <th>Tingkat</th>
                                <th>Semester</th>
                                <th>Jumlah Siswa</th>
                                <th>Wali Kelas</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($daftar as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td><span class="d-block text-high-em">{{ $item->nama }}</span></td>
                                    <td>{{ $item->tingkat }}</td>
                                    <td>{{ $item->tahunAjaran->nama }} {{ $item->tahunAjaran->semester }}</td>
                                    <td>{{ $item->siswa_count }}</td>
                                    <td>
                                        <form method="POST" action="{{ route('admin.wali-kelas.update', $item) }}" class="d-flex align-items-center">
                                            @csrf
                                            @method('PUT')
                                            <select name="wali_kelas_id" class="form-select form-select-sm me-2" style="min-width: 220px;">
                                                <option value="">-- Belum ditunjuk --</option>
                                                @foreach ($daftarGuru as $g)
                                                    <option value="{{ $g->id }}" {{ $item->wali_kelas_id == $g->id ? 'selected' : '' }}>{{ $g->name }}</option>
                                                @endforeach
                                            </select>
                                            <button type="submit" class="btn btn-sm btn-primary">Simpan</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">Belum ada rombel pada semester ini. Buat dulu di menu Akademik &gt; Kelas &amp; Rombel.</td>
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

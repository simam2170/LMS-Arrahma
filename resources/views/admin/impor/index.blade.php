@extends('layouts.admin.app')

@section('title', 'Impor Data')

@section('content')
    <!-- Page Header -->
    <div class="hk-pg-header pt-7">
        <div class="d-flex flex-wrap justify-content-between flex-1">
            <div class="mb-lg-0 mb-2 me-8">
                <h1 class="pg-title">Impor Data dari Excel / PDF</h1>
                <p>Tambahkan data guru, siswa, atau nilai sekaligus dari file Excel (xlsx, xls, csv) atau PDF.</p>
            </div>
        </div>
    </div>
    <!-- /Page Header -->

    <!-- Page Body -->
    <div class="hk-pg-body">
        @include('layouts.admin.alert')

        @php $hasil = session('hasil_impor'); @endphp
        @if ($hasil)
            <div class="card card-border mb-3">
                <div class="card-header"><h6>Hasil Impor {{ ucfirst($hasil['jenis']) }}</h6></div>
                <div class="card-body">
                    <p class="mb-2">
                        <span class="badge badge-soft-success me-2">{{ $hasil['berhasil'] }} berhasil</span>
                        <span class="badge badge-soft-danger">{{ count($hasil['gagal']) }} dilewati</span>
                    </p>
                    @if ($hasil['berhasil'] > 0 && $hasil['jenis'] != 'nilai')
                        <p class="fs-7 text-muted">Akun yang password-nya dikosongkan di file memakai password awal <strong>{{ \App\Http\Controllers\Admin\ImporController::PASSWORD_DEFAULT }}</strong>.</p>
                    @endif
                    @if (count($hasil['gagal']))
                        <p class="mb-1 fw-medium">Baris yang dilewati:</p>
                        <ul class="mb-0">
                            @foreach ($hasil['gagal'] as $pesan)
                                <li>{{ $pesan }}</li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        @endif

        <div class="row">
            <div class="col-lg-7 mb-3">
                <div class="card card-border mb-0 h-100">
                    <div class="card-header"><h6>Unggah File</h6></div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('admin.impor.proses') }}" enctype="multipart/form-data">
                            @csrf

                            <div class="form-group">
                                <label class="form-label">Jenis Data</label>
                                <select class="form-select @error('jenis') is-invalid @enderror" name="jenis" id="jenis">
                                    <option value="guru" {{ old('jenis') == 'guru' ? 'selected' : '' }}>Data Guru</option>
                                    <option value="siswa" {{ old('jenis') == 'siswa' ? 'selected' : '' }}>Data Siswa</option>
                                    <option value="nilai" {{ old('jenis') == 'nilai' ? 'selected' : '' }}>Nilai per Semester</option>
                                </select>
                                @error('jenis')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="form-group" id="grupSemester" style="display: none;">
                                <label class="form-label">Semester</label>
                                <select class="form-select @error('tahun_ajaran_id') is-invalid @enderror" name="tahun_ajaran_id">
                                    <option value="">--</option>
                                    @foreach ($daftarTahun as $t)
                                        <option value="{{ $t->id }}" {{ old('tahun_ajaran_id', $t->aktif ? $t->id : '') == $t->id ? 'selected' : '' }}>{{ $t->nama }} - {{ $t->semester }}{{ $t->aktif ? ' (aktif)' : '' }}</option>
                                    @endforeach
                                </select>
                                @error('tahun_ajaran_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="form-group">
                                <label class="form-label">File Excel atau PDF</label>
                                <input class="form-control @error('file') is-invalid @enderror" type="file" name="file" accept=".xlsx,.xls,.csv,.pdf" />
                                @error('file')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                <small class="form-text text-muted">Format xlsx, xls, csv, atau pdf. Maksimal 5 MB. Baris pertama harus berisi nama kolom.</small>
                            </div>

                            <div class="d-flex justify-content-end mt-4">
                                <button type="submit" class="btn btn-primary">Impor Sekarang</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-5 mb-3">
                <div class="card card-border mb-0 h-100">
                    <div class="card-header"><h6>Template &amp; Format Kolom</h6></div>
                    <div class="card-body">
                        <p class="fs-7">Unduh template, isi datanya, lalu unggah. Jangan mengubah nama kolom di baris pertama.</p>

                        <div class="d-flex flex-wrap mb-3">
                            <a href="{{ route('admin.impor.template', 'guru') }}" class="btn btn-sm btn-outline-light me-2 mb-2">Template Guru</a>
                            <a href="{{ route('admin.impor.template', 'siswa') }}" class="btn btn-sm btn-outline-light me-2 mb-2">Template Siswa</a>
                            <a href="{{ route('admin.impor.template', 'nilai') }}" class="btn btn-sm btn-outline-light mb-2">Template Nilai</a>
                        </div>

                        <ul class="fs-7 mb-0">
                            <li><strong>Guru:</strong> nama*, email*, password, nip, jenis_kelamin (L/P), no_hp, alamat</li>
                            <li><strong>Siswa:</strong> nama*, email*, password, nis, nisn, jenis_kelamin (L/P), tempat_lahir, tanggal_lahir (YYYY-MM-DD), no_hp, alamat, rombel (nama rombel)</li>
                            <li><strong>Nilai:</strong> nis*, kode_mapel*, tugas*, uts*, uas* (angka 0-100)</li>
                        </ul>
                        <p class="fs-7 text-muted mt-3 mb-2"><strong>Impor PDF:</strong> PDF harus berupa tabel berbasis teks (misalnya hasil Save as PDF dari template Excel), dengan judul kolom sama seperti template. PDF hasil scan atau foto tidak bisa dibaca, gunakan Excel.</p>
                        <p class="fs-7 text-muted mb-0">* wajib. Password kosong = password awal. Nilai yang sudah ada untuk siswa, mapel, dan semester yang sama akan diperbarui.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /Page Body -->
@endsection

@push('scripts')
    <script>
        $(function () {
            // Pilihan semester hanya muncul untuk impor nilai
            function aturSemester() {
                $('#grupSemester').toggle($('#jenis').val() === 'nilai');
            }
            $('#jenis').on('change', aturSemester);
            aturSemester();
        });
    </script>
@endpush

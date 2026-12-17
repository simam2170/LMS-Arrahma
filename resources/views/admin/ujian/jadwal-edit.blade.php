@extends('layouts.admin.app')

@section('title', 'Edit Sesi Ujian')

@section('content')
    <div class="hk-pg-header pt-7">
        <h1 class="pg-title">Edit Sesi Ujian</h1>
        <p>{{ $ujian->nama }}</p>
    </div>

    <div class="hk-pg-body">
        <div class="card card-border">
            <div class="card-body">
                <form method="POST" action="{{ route('admin.ujian.jadwal.update', $sesi) }}">
                    @csrf
                    @method('PUT')
                    @include('admin.ujian._form_sesi')

                    <div class="d-flex justify-content-end mt-4">
                        <a href="{{ route('admin.ujian.jadwal.index', $ujian) }}" class="btn btn-secondary me-2">Batal</a>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

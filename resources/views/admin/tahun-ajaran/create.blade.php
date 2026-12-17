@extends('layouts.admin.app')

@section('title', 'Tambah Tahun Ajaran')

@section('content')
    <div class="hk-pg-header pt-7">
        <h1 class="pg-title">Tambah Tahun Ajaran</h1>
    </div>

    <div class="hk-pg-body">
        <div class="card card-border">
            <div class="card-body">
                <form method="POST" action="{{ route('admin.tahun-ajaran.store') }}">
                    @csrf
                    @include('admin.tahun-ajaran._form')
                </form>
            </div>
        </div>
    </div>
@endsection

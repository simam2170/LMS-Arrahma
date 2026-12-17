@extends('layouts.admin.app')

@section('title', 'Tambah Mata Pelajaran')

@section('content')
    <div class="hk-pg-header pt-7">
        <h1 class="pg-title">Tambah Mata Pelajaran</h1>
    </div>

    <div class="hk-pg-body">
        <div class="card card-border">
            <div class="card-body">
                <form method="POST" action="{{ route('admin.mapel.store') }}">
                    @csrf
                    @include('admin.mapel._form')
                </form>
            </div>
        </div>
    </div>
@endsection

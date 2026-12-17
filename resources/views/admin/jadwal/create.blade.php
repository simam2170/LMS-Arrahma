@extends('layouts.admin.app')

@section('title', 'Tambah Jadwal')

@section('content')
    <div class="hk-pg-header pt-7">
        <h1 class="pg-title">Tambah Jadwal</h1>
    </div>

    <div class="hk-pg-body">
        <div class="card card-border">
            <div class="card-body">
                <form method="POST" action="{{ route('admin.jadwal.store') }}">
                    @csrf
                    @include('admin.jadwal._form')
                </form>
            </div>
        </div>
    </div>
@endsection

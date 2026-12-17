@extends('layouts.admin.app')

@section('title', 'Tambah Paket Ujian')

@section('content')
    <div class="hk-pg-header pt-7">
        <h1 class="pg-title">Tambah Paket Ujian</h1>
    </div>

    <div class="hk-pg-body">
        <div class="card card-border">
            <div class="card-body">
                <form method="POST" action="{{ route('admin.ujian.store') }}">
                    @csrf
                    @include('admin.ujian._form')
                </form>
            </div>
        </div>
    </div>
@endsection

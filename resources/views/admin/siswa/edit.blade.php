@extends('layouts.admin.app')

@section('title', 'Edit Siswa')

@section('content')
    <div class="hk-pg-header pt-7">
        <h1 class="pg-title">Edit Siswa</h1>
    </div>

    <div class="hk-pg-body">
        <div class="card card-border">
            <div class="card-body">
                <form method="POST" action="{{ route('admin.siswa.update', $siswa) }}">
                    @csrf
                    @method('PUT')
                    @include('admin.siswa._form')
                </form>
            </div>
        </div>
    </div>
@endsection

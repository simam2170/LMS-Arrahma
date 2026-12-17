@extends('layouts.admin.app')

@section('title', 'Edit Tahun Ajaran')

@section('content')
    <div class="hk-pg-header pt-7">
        <h1 class="pg-title">Edit Tahun Ajaran</h1>
    </div>

    <div class="hk-pg-body">
        <div class="card card-border">
            <div class="card-body">
                <form method="POST" action="{{ route('admin.tahun-ajaran.update', $tahunAjaran) }}">
                    @csrf
                    @method('PUT')
                    @include('admin.tahun-ajaran._form')
                </form>
            </div>
        </div>
    </div>
@endsection

@extends('layouts.admin.app')

@section('title', 'Edit Paket Ujian')

@section('content')
    <div class="hk-pg-header pt-7">
        <h1 class="pg-title">Edit Paket Ujian</h1>
    </div>

    <div class="hk-pg-body">
        <div class="card card-border">
            <div class="card-body">
                <form method="POST" action="{{ route('admin.ujian.update', $ujian) }}">
                    @csrf
                    @method('PUT')
                    @include('admin.ujian._form')
                </form>
            </div>
        </div>
    </div>
@endsection

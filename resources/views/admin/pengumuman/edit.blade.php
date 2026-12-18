@extends('layouts.admin.app')

@section('title', 'Edit Pengumuman')

@section('content')
    <div class="hk-pg-header pt-7">
        <h1 class="pg-title">Edit Pengumuman</h1>
    </div>

    <div class="hk-pg-body">
        <div class="card card-border">
            <div class="card-body">
                <form method="POST" action="{{ route('admin.pengumuman.update', $pengumuman) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    @include('admin.pengumuman._form')
                </form>
            </div>
        </div>
    </div>
@endsection

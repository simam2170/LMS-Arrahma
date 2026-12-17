@extends('layouts.admin.app')

@section('title', 'Edit Nilai')

@section('content')
    <div class="hk-pg-header pt-7">
        <h1 class="pg-title">Edit Nilai</h1>
    </div>

    <div class="hk-pg-body">
        <div class="card card-border">
            <div class="card-body">
                <form method="POST" action="{{ route('admin.nilai.update', $nilai) }}">
                    @csrf
                    @method('PUT')
                    @include('admin.nilai._form')
                </form>
            </div>
        </div>
    </div>
@endsection

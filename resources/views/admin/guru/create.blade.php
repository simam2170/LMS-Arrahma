@extends('layouts.admin.app')

@section('title', 'Tambah Guru')

@section('content')
    <div class="hk-pg-header pt-7">
        <h1 class="pg-title">Tambah Guru</h1>
    </div>

    <div class="hk-pg-body">
        <div class="card card-border">
            <div class="card-body">
                <form method="POST" action="{{ route('admin.guru.store') }}">
                    @csrf
                    @include('admin.guru._form')
                </form>
            </div>
        </div>
    </div>
@endsection

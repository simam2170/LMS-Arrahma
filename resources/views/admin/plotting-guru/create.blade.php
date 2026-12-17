@extends('layouts.admin.app')

@section('title', 'Tambah Plotting Guru')

@section('content')
    <div class="hk-pg-header pt-7">
        <h1 class="pg-title">Tambah Plotting Guru</h1>
    </div>

    <div class="hk-pg-body">
        <div class="card card-border">
            <div class="card-body">
                <form method="POST" action="{{ route('admin.plotting-guru.store') }}">
                    @csrf
                    @include('admin.plotting-guru._form')
                </form>
            </div>
        </div>
    </div>
@endsection

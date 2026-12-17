@extends('layouts.admin.app')

@section('title', 'Edit Guru')

@section('content')
    <div class="hk-pg-header pt-7">
        <h1 class="pg-title">Edit Guru</h1>
    </div>

    <div class="hk-pg-body">
        <div class="card card-border">
            <div class="card-body">
                <form method="POST" action="{{ route('admin.guru.update', $guru) }}">
                    @csrf
                    @method('PUT')
                    @include('admin.guru._form')
                </form>
            </div>
        </div>
    </div>
@endsection

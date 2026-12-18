@extends('layouts.admin.app')

@section('title', 'Edit Sesi SPP')

@section('content')
    <div class="hk-pg-header pt-7">
        <h1 class="pg-title">Edit Sesi SPP</h1>
    </div>

    <div class="hk-pg-body">
        <div class="card card-border">
            <div class="card-body">
                <form method="POST" action="{{ route('admin.spp.update', $spp) }}">
                    @csrf
                    @method('PUT')
                    @include('admin.spp._form')
                </form>
            </div>
        </div>
    </div>
@endsection

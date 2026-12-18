@extends('layouts.admin.app')

@section('title', 'Buka Sesi Penagihan SPP')

@section('content')
    <div class="hk-pg-header pt-7">
        <h1 class="pg-title">Buka Sesi Penagihan SPP</h1>
    </div>

    <div class="hk-pg-body">
        <div class="card card-border">
            <div class="card-body">
                <form method="POST" action="{{ route('admin.spp.store') }}">
                    @csrf
                    @include('admin.spp._form')
                </form>
            </div>
        </div>
    </div>
@endsection

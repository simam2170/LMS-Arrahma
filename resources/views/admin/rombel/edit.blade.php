@extends('layouts.admin.app')

@section('title', 'Edit Rombel')

@section('content')
    <div class="hk-pg-header pt-7">
        <h1 class="pg-title">Edit Rombel</h1>
    </div>

    <div class="hk-pg-body">
        <div class="card card-border">
            <div class="card-body">
                <form method="POST" action="{{ route('admin.rombel.update', $rombel) }}">
                    @csrf
                    @method('PUT')
                    @include('admin.rombel._form')
                </form>
            </div>
        </div>
    </div>
@endsection

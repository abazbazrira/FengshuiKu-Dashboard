@extends('adminlte::page')
@section('title', 'Create Permission')

@section('content_header')
    <h1>Create Permission</h1>
@stop

@section('content')
    @include('admin._partials.flash')

    <div class="card">
        <form method="POST" action="{{ route('admin.permissions.store') }}">
            @csrf
            <div class="card-body">
                @include('admin.permissions._form')
            </div>
            <div class="card-footer">
                <a href="{{ route('admin.permissions.index') }}" class="btn btn-secondary">Back</a>
                <button class="btn btn-primary">Save</button>
            </div>
        </form>
    </div>
@stop

@extends('adminlte::page')
@section('title', 'Edit Permission')

@section('content_header')
    <h1>Edit Permission</h1>
@stop

@section('content')
    @include('admin._partials.flash')

    <div class="card">
        <form method="POST" action="{{ route('admin.permissions.update', $permission) }}">
            @csrf
            @method('PUT')
            <div class="card-body">
                @include('admin.permissions._form', ['permission' => $permission])
            </div>
            <div class="card-footer">
                <a href="{{ route('admin.permissions.index') }}" class="btn btn-secondary">Back</a>
                <button class="btn btn-primary">Update</button>
            </div>
        </form>
    </div>
@stop

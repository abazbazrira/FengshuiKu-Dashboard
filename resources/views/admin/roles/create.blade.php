@extends('adminlte::page')
@section('title', 'Create Role')

@section('content_header')
    <h1>Create Role</h1>
@stop

@section('content')
    @include('admin._partials.flash')

    <div class="card">
        <form method="POST" action="{{ route('admin.roles.store') }}">
            @csrf
            <div class="card-body">
                @include('admin.roles._form', ['permissionGroups' => $permissionGroups])
            </div>
            <div class="card-footer">
                <a href="{{ route('admin.roles.index') }}" class="btn btn-secondary">Back</a>
                <button class="btn btn-primary">Save</button>
            </div>
        </form>
    </div>
@stop

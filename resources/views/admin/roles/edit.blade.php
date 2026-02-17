@extends('adminlte::page')
@section('title', 'Edit Role')

@section('content_header')
    <h1>Edit Role</h1>
@stop

@section('content')
    @include('admin._partials.flash')

    <div class="card">
        <form method="POST" action="{{ route('admin.roles.update', $role) }}">
            @csrf
            @method('PUT')
            <div class="card-body">
                @include('admin.roles._form', [
                    'role' => $role,
                    'permissionGroups' => $permissionGroups,
                    'selectedPermissionIds' => $selectedPermissionIds,
                ])
            </div>
            <div class="card-footer">
                <a href="{{ route('admin.roles.index') }}" class="btn btn-secondary">Back</a>
                <button class="btn btn-primary">Update</button>
            </div>
        </form>
    </div>
@stop

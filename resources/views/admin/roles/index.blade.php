@extends('adminlte::page')
@section('title', 'Roles')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1 class="mb-0">Roles</h1>
        @can('admin.roles.create')
            <a href="{{ route('admin.roles.create') }}" class="btn btn-primary">Create Role</a>
        @endcan
    </div>
@stop

@section('content')
    @include('admin._partials.flash')

    <div class="card">
        <div class="card-body table-responsive p-0">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Users</th>
                        <th style="width: 180px;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($roles as $r)
                        <tr>
                            <td>{{ $r->name }}</td>
                            <td>{{ $r->users_count }}</td>
                            <td>
                                @can('admin.roles.edit')
                                    <a class="btn btn-sm btn-warning" href="{{ route('admin.roles.edit', $r) }}">Edit</a>
                                @endcan

                                @can('admin.roles.destroy')
                                    <form action="{{ route('admin.roles.destroy', $r) }}" method="POST" class="d-inline"
                                        onsubmit="return confirm('Hapus role ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger">Delete</button>
                                    </form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center text-muted p-4">No data</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="card-footer">
            {{ $roles->links() }}
        </div>
    </div>
@stop

@extends('adminlte::page')
@section('title', 'Permissions')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1 class="mb-0">Permissions</h1>
        @can('admin.permissions.create')
            <a href="{{ route('admin.permissions.create') }}" class="btn btn-primary">Create Permission</a>
        @endcan
    </div>
@stop

@section('content')
    @include('admin._partials.flash')

    <div class="card">
        <div class="card-body">
            <form class="form-inline mb-3" method="GET" action="{{ route('admin.permissions.index') }}">
                <input name="q" class="form-control mr-2" style="width: 320px;" placeholder="Search permission..."
                    value="{{ $q }}">
                <button class="btn btn-secondary">Search</button>
                <a class="btn btn-outline-secondary ml-2" href="{{ route('admin.permissions.index') }}">Reset</a>
            </form>

            <div class="alert alert-info">
                Untuk permission <code>admin.*</code>, gunakan:
                <code>php artisan rbac:generate --prefix=admin. --purge</code>
            </div>

            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Guard</th>
                            <th style="width: 200px;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($permissions as $p)
                            <tr>
                                <td>
                                    <code>{{ $p->name }}</code>
                                    @if (str_starts_with($p->name, 'admin.'))
                                        <span class="badge badge-secondary">system</span>
                                    @endif
                                </td>
                                <td>{{ $p->guard_name }}</td>
                                <td>
                                    @if (!str_starts_with($p->name, 'admin.'))
                                        @can('admin.permissions.edit')
                                            <a class="btn btn-sm btn-warning"
                                                href="{{ route('admin.permissions.edit', $p) }}">Edit</a>
                                        @endcan

                                        @can('admin.permissions.destroy')
                                            <form action="{{ route('admin.permissions.destroy', $p) }}" method="POST"
                                                class="d-inline" onsubmit="return confirm('Hapus permission ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-danger">Delete</button>
                                            </form>
                                        @endcan
                                    @else
                                        <span class="text-muted">Managed by rbac:generate</span>
                                    @endif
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
        </div>

        <div class="card-footer">
            {{ $permissions->links() }}
        </div>
    </div>
@stop

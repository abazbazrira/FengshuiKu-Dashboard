@extends('adminlte::page')
@section('title', 'Users')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1 class="mb-0">Users</h1>
        @can('admin.users.create')
            <a href="{{ route('admin.users.create') }}" class="btn btn-primary">Create User</a>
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
                        <th>ID</th>
                        <th>Avatar</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Roles</th>
                        <th style="width: 180px;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $u)
                        <tr>
                            <td>{{ $u->id }}</td>
                            <td>
                                @if ($u->avatar_url)
                                    <img src="{{ $u->avatar_url }}" alt="avatar"
                                        style="width:32px;height:32px;border-radius:50%;object-fit:cover;">
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>{{ $u->name }}</td>
                            <td>{{ $u->email }}</td>
                            <td>
                                @forelse($u->roles as $r)
                                    <span class="badge badge-info">{{ $r->name }}</span>
                                @empty
                                    <span class="text-muted">-</span>
                                @endforelse
                            </td>
                            <td>
                                @can('admin.users.edit')
                                    <a class="btn btn-sm btn-warning" href="{{ route('admin.users.edit', $u) }}">Edit</a>
                                @endcan

                                @can('admin.users.destroy')
                                    <form action="{{ route('admin.users.destroy', $u) }}" method="POST" class="d-inline"
                                        onsubmit="return confirm('Hapus user ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger">Delete</button>
                                    </form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted p-4">No data</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="card-footer">
            {{ $users->links() }}
        </div>
    </div>
@stop

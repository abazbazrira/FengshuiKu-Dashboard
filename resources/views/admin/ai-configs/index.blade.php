@extends('adminlte::page')

@section('title', 'AI Configuration')

@section('content_header')
    <div class="d-flex justify-content-between">
        <h1>AI Configuration</h1>
        @can('admin.ai-configs.create')
            <a href="{{ route('admin.ai-configs.create') }}" class="btn btn-primary">Create New</a>
        @endcan
    </div>
@stop

@section('content')
    @include('admin._partials.flash')

    <div class="card">
        <div class="card-body p-0">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th style="width: 10px">#</th>
                        <th>Key</th>
                        <th>Name</th>
                        <th>Type</th>
                        <th>Status</th>
                        <th style="width: 150px">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($items as $item)
                        <tr>
                            <td>{{ $loop->iteration + ($items->currentPage() - 1) * $items->perPage() }}</td>
                            <td><code>{{ $item->key }}</code></td>
                            <td>{{ $item->name }}</td>
                            <td>
                                <span
                                    class="badge badge-info">{{ strtoupper(str_replace('_', ' ', $item->config_type)) }}</span>
                            </td>
                            <td>
                                @if ($item->is_active)
                                    <span class="badge badge-success">Active</span>
                                @else
                                    <span class="badge badge-danger">Inactive</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group">
                                    @can('admin.ai-configs.edit')
                                        <a href="{{ route('admin.ai-configs.edit', $item) }}"
                                            class="btn btn-sm btn-warning">Edit</a>
                                    @endcan
                                    @can('admin.ai-configs.destroy')
                                        <form action="{{ route('admin.ai-configs.destroy', $item) }}" method="POST"
                                            onsubmit="return confirm('Are you sure you want to delete this?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                        </form>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">No AI configs found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer clearfix">
            {{ $items->links() }}
        </div>
    </div>
@stop

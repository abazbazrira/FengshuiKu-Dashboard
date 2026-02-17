@extends('adminlte::page')
@section('title', 'Banner')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1 class="mb-0">Banner</h1>
        @can('admin.banners.create')
            <a href="{{ route('admin.banners.create') }}" class="btn btn-primary">Create</a>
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
                        <th>Type</th>
                        <th>Image</th>
                        <th>Link</th>
                        <th style="width:180px;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($items as $row)
                        <tr>
                            <td>{{ \App\Models\Banner::TYPES[$row->type] }}</td>
                            <td>
                                @php
                                    $img = $row->image ?? null;

                                    $isUrl =
                                        is_string($img) &&
                                        (str_starts_with($img, 'http://') || str_starts_with($img, 'https://'));
                                    $src = $img ? ($isUrl ? $img : asset('storage/' . ltrim($img, '/'))) : null;
                                @endphp

                                @if ($src)
                                    <a href="{{ $src }}" target="_blank" title="Open image">
                                        <img src="{{ $src }}" alt="thumb"
                                            style="width:56px;height:56px;object-fit:cover;border-radius:8px;border:1px solid #ddd;">
                                    </a>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>{{ $row->link }}</td>
                            <td>
                                @can('admin.banners.edit')
                                    <a class="btn btn-sm btn-warning"
                                        href="{{ route('admin.banners.edit', ['banner' => $row]) }}">Edit</a>
                                @endcan

                                @can('admin.banners.destroy')
                                    <form action="{{ route('admin.banners.destroy', ['banner' => $row]) }}" method="POST"
                                        class="d-inline" onsubmit="return confirm('Delete this item?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger">Delete</button>
                                    </form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="99" class="text-center text-muted p-4">No data</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="card-footer">
            {{ $items->links() }}
        </div>
    </div>
@stop

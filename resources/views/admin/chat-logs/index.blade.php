@extends('adminlte::page')

@section('title', 'Chat Logs')

@section('content_header')
    <h1>Chat Logs</h1>
@stop

@section('content')
    @include('admin._partials.flash')

    {{-- Token Usage Summary --}}
    <div class="row mb-3">
        <div class="col-lg-3 col-6">
            <div class="info-box bg-gradient-info">
                <span class="info-box-icon"><i class="fas fa-arrow-down"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Input Tokens</span>
                    <span class="info-box-number">{{ number_format($totalInputTokens) }}</span>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="info-box bg-gradient-success">
                <span class="info-box-icon"><i class="fas fa-arrow-up"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Output Tokens</span>
                    <span class="info-box-number">{{ number_format($totalOutputTokens) }}</span>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="info-box bg-gradient-primary">
                <span class="info-box-icon"><i class="fas fa-coins"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">This Month (In/Out)</span>
                    <span class="info-box-number">{{ number_format($tokensThisMonth->input ?? 0) }} /
                        {{ number_format($tokensThisMonth->output ?? 0) }}</span>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="info-box bg-gradient-warning">
                <span class="info-box-icon"><i class="fas fa-calculator"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Total All Time</span>
                    <span class="info-box-number">{{ number_format($totalInputTokens + $totalOutputTokens) }}</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Filters --}}
    <div class="card card-outline card-primary collapsed-card">
        <div class="card-header">
            <h3 class="card-title">Filters</h3>
            <div class="card-tools">
                <button type="button" class="btn btn-tool" data-card-widget="collapse">
                    <i class="fas fa-plus"></i>
                </button>
            </div>
        </div>
        <div class="card-body" style="display: none;">
            <form method="GET" action="{{ route('admin.chat-logs.index') }}">
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>User Email</label>
                            <input type="text" name="email" class="form-control" value="{{ request('email') }}"
                                placeholder="Search email...">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Context Type</label>
                            <select name="context_type" class="form-control">
                                <option value="">All Types</option>
                                @foreach ($contextTypes as $type)
                                    <option value="{{ $type }}"
                                        {{ request('context_type') == $type ? 'selected' : '' }}>{{ $type }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label>Date From</label>
                            <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label>Date To</label>
                            <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <div>
                                <button type="submit" class="btn btn-primary">Filter</button>
                                <a href="{{ route('admin.chat-logs.index') }}" class="btn btn-default">Reset</a>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Data Table --}}
    <div class="card">
        <div class="card-body p-0">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th style="width: 10px">#</th>
                        <th>User</th>
                        <th>Title</th>
                        <th>Context</th>
                        <th>Messages</th>
                        <th>Status</th>
                        <th>Created</th>
                        <th style="width: 80px">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($items as $item)
                        <tr>
                            <td>{{ $loop->iteration + ($items->currentPage() - 1) * $items->perPage() }}</td>
                            <td>
                                <small>{{ $item->user->email ?? 'N/A' }}</small>
                                @if ($item->user->full_name)
                                    <br><small class="text-muted">{{ $item->user->full_name }}</small>
                                @endif
                            </td>
                            <td>{{ Str::limit($item->title ?? 'Untitled', 40) }}</td>
                            <td><span class="badge badge-secondary">{{ $item->context_type }}</span></td>
                            <td><span class="badge badge-info">{{ $item->messages_count }}</span></td>
                            <td>
                                @if ($item->is_active)
                                    <span class="badge badge-success">Active</span>
                                @else
                                    <span class="badge badge-danger">Closed</span>
                                @endif
                            </td>
                            <td>{{ $item->created_at->format('d M Y H:i') }}</td>
                            <td>
                                @can('admin.chat-logs.show')
                                    <a href="{{ route('admin.chat-logs.show', $item) }}" class="btn btn-sm btn-info">
                                        <i class="fas fa-eye"></i> View
                                    </a>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center">No chat sessions found.</td>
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

@extends('adminlte::page')

@section('title', 'Members')

@section('content_header')
    <h1><i class="fas fa-users"></i> Member Management</h1>
@stop

@section('content')
    @include('admin._partials.flash')

    {{-- Summary Cards --}}
    <div class="row mb-3">
        <div class="col-md-3">
            <a href="{{ route('admin.members.index') }}" class="text-reset text-decoration-none">
                <div class="info-box bg-info">
                    <span class="info-box-icon"><i class="fas fa-users"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Total Users</span>
                        <span class="info-box-number">{{ number_format($totalUsers) }}</span>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-3">
            <a href="{{ route('admin.members.index', ['status' => 'ACTIVE']) }}" class="text-reset text-decoration-none">
                <div class="info-box bg-success">
                    <span class="info-box-icon"><i class="fas fa-user-check"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Active</span>
                        <span class="info-box-number">{{ number_format($activeSubscribers) }}</span>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-3">
            <a href="{{ route('admin.members.index', ['status' => 'EXPIRED']) }}" class="text-reset text-decoration-none">
                <div class="info-box bg-secondary">
                    <span class="info-box-icon"><i class="fas fa-user-times"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Expired</span>
                        <span class="info-box-number">{{ number_format($expiredSubscribers) }}</span>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-3">
            <a href="{{ route('admin.members.index', ['status' => 'TRIAL']) }}" class="text-reset text-decoration-none">
                <div class="info-box bg-warning">
                    <span class="info-box-icon"><i class="fas fa-user-clock"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Trial</span>
                        <span class="info-box-number">{{ number_format($trialUsers) }}</span>
                    </div>
                </div>
            </a>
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
            <form method="GET" action="{{ route('admin.members.index') }}">
                <div class="row">
                    <div class="col-md-2">
                        <div class="form-group">
                            <label>Status</label>
                            <select name="status" class="form-control">
                                <option value="">All Status</option>
                                @foreach ($statuses as $key => $label)
                                    <option value="{{ $key }}" {{ request('status') == $key ? 'selected' : '' }}>
                                        {{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Email</label>
                            <input type="text" name="email" class="form-control" value="{{ request('email') }}"
                                placeholder="Search email...">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Name</label>
                            <input type="text" name="name" class="form-control" value="{{ request('name') }}"
                                placeholder="Search name...">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <div>
                                <button type="submit" class="btn btn-primary">Filter</button>
                                <a href="{{ route('admin.members.index') }}" class="btn btn-secondary">Reset</a>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Data Table --}}
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Member List</h3>
            <div class="card-tools">
                @can('admin.members.create')
                    <a href="{{ route('admin.members.create') }}" class="btn btn-sm btn-primary">
                        <i class="fas fa-plus"></i> Add New
                    </a>
                @endcan
            </div>
        </div>
        <div class="card-body p-0">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th style="width: 10px">#</th>
                        <th>User</th>
                        <th>Status</th>
                        <th>Plan</th>
                        <th>Expires At</th>
                        <th>Joined</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($items as $item)
                        <tr>
                            <td>{{ $loop->iteration + ($items->currentPage() - 1) * $items->perPage() }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    @if ($item->avatar_url)
                                        <img src="{{ $item->avatar_url }}" class="img-circle mr-2"
                                            style="width: 32px; height: 32px; object-fit: cover;">
                                    @else
                                        <div class="img-circle bg-secondary mr-2 d-flex align-items-center justify-content-center"
                                            style="width: 32px; height: 32px;">
                                            <i class="fas fa-user text-white"></i>
                                        </div>
                                    @endif
                                    <div>
                                        {{ $item->email }}
                                        @if ($item->full_name)
                                            <br><small class="text-muted">{{ $item->full_name }}</small>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge {{ $item->subscription_badge_class }}">
                                    {{ $item->subscription_status }}
                                </span>
                            </td>
                            <td>
                                @if ($item->latestSubscription?->plan)
                                    {{ $item->latestSubscription->plan->name ?? '-' }}
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if ($item->latestSubscription?->end_at)
                                    {{ $item->latestSubscription->end_at->format('d M Y') }}
                                    @if ($item->latestSubscription->end_at->isPast())
                                        <br><small class="text-danger">Expired</small>
                                    @else
                                        <br><small
                                            class="text-success">{{ $item->latestSubscription->end_at->diffForHumans() }}</small>
                                    @endif
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>{{ $item->created_at->format('d M Y') }}</td>
                            <td>
                                <div class="btn-group">
                                    @can('admin.members.edit')
                                        <a href="{{ route('admin.members.edit', $item->id) }}"
                                            class="btn btn-sm btn-warning">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    @endcan
                                    @can('admin.members.destroy')
                                        <form action="{{ route('admin.members.destroy', $item->id) }}" method="POST"
                                            style="display: inline-block;"
                                            onsubmit="return confirm('Are you sure you want to delete this item?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger"><i
                                                    class="fas fa-trash"></i></button>
                                        </form>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">No members found.</td>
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

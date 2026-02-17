@extends('adminlte::page')

@section('title', 'Payments')

@section('content_header')
    <h1><i class="fas fa-credit-card"></i> Payments</h1>
@stop

@section('content')
    @include('admin._partials.flash')

    {{-- Summary Cards --}}
    <div class="row mb-3">
        <div class="col-md-6">
            <div class="info-box bg-success">
                <span class="info-box-icon"><i class="fas fa-check-circle"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Revenue (Paid)</span>
                    <span class="info-box-number">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="info-box bg-warning">
                <span class="info-box-icon"><i class="fas fa-clock"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Pending Payments</span>
                    <span class="info-box-number">Rp {{ number_format($pendingAmount, 0, ',', '.') }}</span>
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
            <form method="GET" action="{{ route('admin.payments.index') }}">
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
                    <div class="col-md-2">
                        <div class="form-group">
                            <label>Provider</label>
                            <select name="provider" class="form-control">
                                <option value="">All Providers</option>
                                @foreach ($providers as $provider)
                                    <option value="{{ $provider }}"
                                        {{ request('provider') == $provider ? 'selected' : '' }}>{{ ucfirst($provider) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>User Email</label>
                            <input type="text" name="email" class="form-control" value="{{ request('email') }}"
                                placeholder="Search...">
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
                    <div class="col-md-1">
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <div>
                                <button type="submit" class="btn btn-primary">Filter</button>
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
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>User</th>
                        <th>Provider</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Paid At</th>
                        <th>Created</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($items as $item)
                        <tr>
                            <td>{{ $loop->iteration + ($items->currentPage() - 1) * $items->perPage() }}</td>
                            <td>
                                <small>{{ $item->user->email ?? 'N/A' }}</small>
                                @if ($item->user->full_name ?? false)
                                    <br><small class="text-muted">{{ $item->user->full_name }}</small>
                                @endif
                            </td>
                            <td>
                                <span class="badge badge-info">{{ strtoupper($item->provider) }}</span>
                                @if ($item->payment_method)
                                    <br><small class="text-muted">{{ $item->payment_method }}</small>
                                @endif
                            </td>
                            <td>
                                <strong>{{ $item->formatted_amount }}</strong>
                                @if ($item->discount > 0)
                                    <br><small class="text-success">-Rp
                                        {{ number_format($item->discount, 0, ',', '.') }}</small>
                                @endif
                            </td>
                            <td>
                                <span class="badge {{ $item->status_badge_class }}">{{ $item->status }}</span>
                            </td>
                            <td>
                                @if ($item->paid_at)
                                    {{ $item->paid_at->format('d M Y H:i') }}
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>{{ $item->created_at->format('d M Y H:i') }}</td>
                            <td>
                                @can('admin.payments.show')
                                    <a href="{{ route('admin.payments.show', $item) }}" class="btn btn-sm btn-info">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center">No payments found.</td>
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

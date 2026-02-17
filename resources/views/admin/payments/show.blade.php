@extends('adminlte::page')

@section('title', 'Payment Details')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1>Payment #{{ $payment->id }}</h1>
        <a href="{{ route('admin.payments.index') }}" class="btn btn-default">
            <i class="fas fa-arrow-left"></i> Back to List
        </a>
    </div>
@stop

@section('content')
    <div class="row">
        <div class="col-md-8">
            {{-- Payment Info --}}
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-credit-card"></i> Payment Information</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless table-sm">
                                <tr>
                                    <th width="40%">External ID</th>
                                    <td><code>{{ $payment->external_id }}</code></td>
                                </tr>
                                <tr>
                                    <th>Provider</th>
                                    <td><span class="badge badge-info">{{ strtoupper($payment->provider) }}</span></td>
                                </tr>
                                <tr>
                                    <th>Payment Method</th>
                                    <td>{{ $payment->payment_method ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Payment Channel</th>
                                    <td>{{ $payment->payment_channel ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Status</th>
                                    <td><span class="badge {{ $payment->status_badge_class }}">{{ $payment->status }}</span>
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless table-sm">
                                <tr>
                                    <th width="40%">Created At</th>
                                    <td>{{ $payment->created_at->format('d M Y H:i:s') }}</td>
                                </tr>
                                <tr>
                                    <th>Paid At</th>
                                    <td>{{ $payment->paid_at ? $payment->paid_at->format('d M Y H:i:s') : '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Expired At</th>
                                    <td>{{ $payment->expired_at ? $payment->expired_at->format('d M Y H:i:s') : '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Cancelled At</th>
                                    <td>{{ $payment->cancelled_at ? $payment->cancelled_at->format('d M Y H:i:s') : '-' }}
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    @if ($payment->failure_code || $payment->failure_message)
                        <div class="alert alert-danger mt-3">
                            <strong>Failure:</strong> {{ $payment->failure_code }}<br>
                            {{ $payment->failure_message }}
                        </div>
                    @endif

                    @if ($payment->provider_object_url)
                        <a href="{{ $payment->provider_object_url }}" target="_blank" class="btn btn-outline-primary mt-2">
                            <i class="fas fa-external-link-alt"></i> View on {{ ucfirst($payment->provider) }}
                        </a>
                    @endif
                </div>
            </div>

            {{-- Raw Response (Collapsible) --}}
            @if ($payment->raw_response)
                <div class="card card-outline card-secondary collapsed-card">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-code"></i> Raw API Response</h3>
                        <div class="card-tools">
                            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                    </div>
                    <div class="card-body" style="display: none;">
                        <pre style="background: #1e1e1e; color: #d4d4d4; padding: 15px; border-radius: 4px; max-height: 400px; overflow: auto;">{{ json_encode($payment->raw_response, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                    </div>
                </div>
            @endif
        </div>

        <div class="col-md-4">
            {{-- Amount Card --}}
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-money-bill-wave"></i> Amount</h3>
                </div>
                <div class="card-body">
                    <table class="table table-borderless table-sm">
                        <tr>
                            <th>Subtotal</th>
                            <td class="text-right">Rp
                                {{ number_format($payment->subtotal ?? $payment->amount, 0, ',', '.') }}</td>
                        </tr>
                        @if ($payment->discount > 0)
                            <tr class="text-success">
                                <th>Discount</th>
                                <td class="text-right">- Rp {{ number_format($payment->discount, 0, ',', '.') }}</td>
                            </tr>
                        @endif
                        <tr class="border-top">
                            <th><strong>Grand Total</strong></th>
                            <td class="text-right"><strong>Rp
                                    {{ number_format($payment->grand_total ?? $payment->amount, 0, ',', '.') }}</strong>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>

            {{-- User Card --}}
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-user"></i> User</h3>
                </div>
                <div class="card-body">
                    @if ($payment->user)
                        <div class="d-flex align-items-center">
                            @if ($payment->user->avatar_url)
                                <img src="{{ $payment->user->avatar_url }}" class="img-circle mr-3" width="50"
                                    alt="Avatar">
                            @else
                                <div class="bg-secondary rounded-circle d-flex align-items-center justify-content-center mr-3"
                                    style="width: 50px; height: 50px;">
                                    <i class="fas fa-user text-white"></i>
                                </div>
                            @endif
                            <div>
                                <strong>{{ $payment->user->full_name ?? 'No Name' }}</strong><br>
                                <small class="text-muted">{{ $payment->user->email }}</small>
                            </div>
                        </div>
                    @else
                        <span class="text-muted">User not found</span>
                    @endif
                </div>
            </div>
        </div>
    </div>
@stop

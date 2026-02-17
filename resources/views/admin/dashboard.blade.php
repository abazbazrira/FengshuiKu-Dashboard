@extends('adminlte::page')
@section('title', 'Dashboard')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1><i class="fas fa-tachometer-alt"></i> Dashboard</h1>
        <span class="text-muted">{{ now()->format('l, d F Y') }}</span>
    </div>
@stop

@section('content')
    {{-- User Stats Row --}}
    <div class="row">
        <div class="col-lg-3 col-6">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3>{{ number_format($totalUsers) }}</h3>
                    <p>Total Users</p>
                </div>
                <div class="icon"><i class="fas fa-users"></i></div>
                <a href="{{ route('admin.members.index') }}" class="small-box-footer">
                    View all <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3>{{ number_format($premiumUsers) }}</h3>
                    <p>Active Subscribers</p>
                </div>
                <div class="icon"><i class="fas fa-crown"></i></div>
                <span class="small-box-footer">{{ $totalUsers > 0 ? round(($premiumUsers / $totalUsers) * 100, 1) : 0 }}% of
                    total</span>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-warning">
                <div class="inner">
                    <h3>{{ number_format($newUsersThisMonth) }}</h3>
                    <p>New This Month</p>
                </div>
                <div class="icon"><i class="fas fa-user-plus"></i></div>
                <span class="small-box-footer">{{ now()->format('F Y') }}</span>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-danger">
                <div class="inner">
                    <h3>{{ number_format($trialUsers) }}</h3>
                    <p>Trial Users</p>
                </div>
                <div class="icon"><i class="fas fa-hourglass-half"></i></div>
                <span class="small-box-footer">Free tier</span>
            </div>
        </div>
    </div>

    {{-- Chat & Token Stats Row --}}
    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-chart-line"></i> Chat Activity (Last 7 Days)</h3>
                </div>
                <div class="card-body">
                    <canvas id="chatActivityChart" height="120"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header bg-gradient-primary">
                    <h3 class="card-title"><i class="fas fa-comments"></i> Chat Stats</h3>
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between">
                            <span>Total Sessions</span>
                            <strong>{{ number_format($totalChatSessions) }}</strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span>Total Messages</span>
                            <strong>{{ number_format($totalMessages) }}</strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span>Messages This Month</span>
                            <strong class="text-success">{{ number_format($messagesThisMonth) }}</strong>
                        </li>
                    </ul>
                </div>
                <div class="card-footer">
                    <a href="{{ route('admin.chat-logs.index') }}" class="btn btn-sm btn-primary">
                        <i class="fas fa-eye"></i> View Chat Logs
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Payment Revenue Row --}}
    <div class="row">
        <div class="col-lg-3 col-6">
            <div class="small-box bg-gradient-success">
                <div class="inner">
                    <h3>Rp {{ \App\Helpers\NumberHelper::formatCurrency($totalRevenue) }}</h3>
                    <p>Total Revenue</p>
                </div>
                <div class="icon"><i class="fas fa-money-bill-wave"></i></div>
                <a href="{{ route('admin.payments.index') }}?status=PAID" class="small-box-footer">
                    View Paid <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-gradient-primary">
                <div class="inner">
                    <h3>Rp {{ \App\Helpers\NumberHelper::formatCurrency($revenueThisMonth) }}</h3>
                    <p>Revenue This Month</p>
                </div>
                <div class="icon"><i class="fas fa-chart-line"></i></div>
                <span class="small-box-footer">{{ now()->format('F Y') }}</span>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-gradient-warning">
                <div class="inner">
                    <h3>{{ number_format($pendingPayments) }}</h3>
                    <p>Pending Payments</p>
                </div>
                <div class="icon"><i class="fas fa-clock"></i></div>
                <a href="{{ route('admin.payments.index') }}?status=PENDING" class="small-box-footer">
                    View Pending <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-gradient-secondary">
                <div class="inner">
                    <h3>Rp {{ \App\Helpers\NumberHelper::formatCurrency($pendingAmount) }}</h3>
                    <p>Pending Amount</p>
                </div>
                <div class="icon"><i class="fas fa-hourglass-half"></i></div>
                <span class="small-box-footer">Awaiting payment</span>
            </div>
        </div>
    </div>

    {{-- Token & AI Config Stats Row --}}
    <div class="row">
        <div class="col-lg-4">
            <div class="card card-outline card-warning">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-coins"></i> Token Usage (This Month)</h3>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-6 border-right">
                            <h4 class="text-primary">{{ number_format($tokenUsage->input_tokens ?? 0) }}</h4>
                            <small class="text-muted">Input Tokens</small>
                        </div>
                        <div class="col-6">
                            <h4 class="text-success">{{ number_format($tokenUsage->output_tokens ?? 0) }}</h4>
                            <small class="text-muted">Output Tokens</small>
                        </div>
                    </div>
                    <hr>
                    <div class="text-center">
                        <h5>Total:
                            {{ number_format(($tokenUsage->input_tokens ?? 0) + ($tokenUsage->output_tokens ?? 0)) }}</h5>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card card-outline card-success">
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between">
                            <span><i class="fas fa-comment-alt text-info"></i> System Prompts</span>
                            <span class="badge badge-info">{{ $activePrompts }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span><i class="fas fa-cog text-secondary"></i> Model Settings</span>
                            <span class="badge badge-secondary">{{ $activeModels }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span><i class="fas fa-tags text-success"></i> Active Plans</span>
                            <span class="badge badge-success">{{ $activePlans }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span><i class="fas fa-ticket-alt text-warning"></i> Promo Codes</span>
                            <span class="badge badge-warning">{{ $activePromoCodes }}</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card card-outline card-info">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-book"></i> Knowledge Base</h3>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span>Total Documents</span>
                        <h4 class="mb-0">{{ $totalKnowledge }}</h4>
                    </div>
                    <div class="progress mb-3" style="height: 25px;">
                        @php
                            $syncedPercent = $totalKnowledge > 0 ? ($syncedKnowledge / $totalKnowledge) * 100 : 0;
                            $pendingPercent = $totalKnowledge > 0 ? ($pendingKnowledge / $totalKnowledge) * 100 : 0;
                        @endphp
                        <div class="progress-bar bg-success" style="width: {{ $syncedPercent }}%">
                            {{ $syncedKnowledge }} Synced
                        </div>
                        <div class="progress-bar bg-warning" style="width: {{ $pendingPercent }}%">
                            {{ $pendingKnowledge }} Pending
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <a href="{{ route('admin.knowledges.index') }}" class="btn btn-sm btn-outline-info">
                        <i class="fas fa-book"></i> Manage Knowledge
                    </a>
                </div>
            </div>
        </div>
    </div>
@stop

@section('js')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('chatActivityChart').getContext('2d');
        const chatActivityChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: {!! json_encode(array_keys($chatActivity)) !!},
                datasets: [{
                    label: 'New Chat Sessions',
                    data: {!! json_encode(array_values($chatActivity)) !!},
                    borderColor: '#007bff',
                    backgroundColor: 'rgba(0, 123, 255, 0.1)',
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });
    </script>
@stop

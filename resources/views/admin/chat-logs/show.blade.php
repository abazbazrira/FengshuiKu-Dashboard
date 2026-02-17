@extends('adminlte::page')

@section('title', 'View Chat Session')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1>Chat Session #{{ $session->id }}</h1>
        <a href="{{ route('admin.chat-logs.index') }}" class="btn btn-default">
            <i class="fas fa-arrow-left"></i> Back to List
        </a>
    </div>
@stop

@section('content')
    {{-- Session Info --}}
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Session Information</h3>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-3">
                    <strong>User:</strong><br>
                    {{ $session->user->email ?? 'N/A' }}
                    @if ($session->user->full_name)
                        <br><small class="text-muted">{{ $session->user->full_name }}</small>
                    @endif
                </div>
                <div class="col-md-3">
                    <strong>Title:</strong><br>
                    {{ $session->title ?? 'Untitled' }}
                </div>
                <div class="col-md-2">
                    <strong>Context:</strong><br>
                    <span class="badge badge-secondary">{{ $session->context_type }}</span>
                </div>
                <div class="col-md-2">
                    <strong>Status:</strong><br>
                    @if ($session->is_active)
                        <span class="badge badge-success">Active</span>
                    @else
                        <span class="badge badge-danger">Closed</span>
                    @endif
                </div>
                <div class="col-md-2">
                    <strong>Created:</strong><br>
                    {{ $session->created_at->format('d M Y H:i') }}
                </div>
            </div>
            <hr>
            <div class="row">
                <div class="col-md-4">
                    <div class="info-box bg-gradient-info mb-0">
                        <span class="info-box-icon"><i class="fas fa-arrow-down"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Input Tokens</span>
                            <span class="info-box-number">{{ number_format($sessionTokens['input']) }}</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="info-box bg-gradient-success mb-0">
                        <span class="info-box-icon"><i class="fas fa-arrow-up"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Output Tokens</span>
                            <span class="info-box-number">{{ number_format($sessionTokens['output']) }}</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="info-box bg-gradient-warning mb-0">
                        <span class="info-box-icon"><i class="fas fa-coins"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Total Tokens</span>
                            <span
                                class="info-box-number">{{ number_format($sessionTokens['input'] + $sessionTokens['output']) }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Chat Messages --}}
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Conversation ({{ $session->messages->count() }} messages)</h3>
        </div>
        <div class="card-body" style="max-height: 600px; overflow-y: auto; background: #f4f6f9;">
            @forelse($session->messages as $message)
                <div class="d-flex mb-3 {{ $message->role === 'user' ? 'justify-content-end' : 'justify-content-start' }}">
                    <div class="card mb-0 {{ $message->role === 'user' ? 'bg-primary text-white' : 'bg-white' }}"
                        style="max-width: 75%; {{ $message->role === 'user' ? '' : 'border-left: 4px solid #28a745;' }}">
                        <div class="card-body py-2 px-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <small class="{{ $message->role === 'user' ? 'text-white-50' : 'text-muted' }}">
                                    <strong>{{ ucfirst($message->role) }}</strong>
                                    @if ($message->is_trial_message)
                                        <span class="badge badge-warning ml-1">Trial</span>
                                    @endif
                                </small>
                                <small class="{{ $message->role === 'user' ? 'text-white-50' : 'text-muted' }}">
                                    {{ $message->created_at->format('H:i') }}
                                </small>
                            </div>
                            <div style="white-space: pre-wrap;">{{ $message->content }}</div>
                            @if ($message->tokens_input || $message->tokens_output)
                                <div class="mt-1">
                                    <small class="{{ $message->role === 'user' ? 'text-white-50' : 'text-muted' }}">
                                        Tokens: {{ $message->tokens_input ?? 0 }} in / {{ $message->tokens_output ?? 0 }}
                                        out
                                    </small>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center text-muted py-5">
                    <i class="fas fa-comments fa-3x mb-3"></i>
                    <p>No messages in this session.</p>
                </div>
            @endforelse
        </div>
    </div>
@stop

@section('css')
    <style>
        .card-body .card {
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }
    </style>
@stop

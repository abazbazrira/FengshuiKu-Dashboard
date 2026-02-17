@extends('adminlte::page')

@section('title', 'Knowledge Management')

@section('content_header')
    <div class="d-flex justify-content-between">
        <h1>Knowledge Management</h1>
        <div>
            @can('admin.knowledges.update')
                <button type="button" class="btn btn-info" id="syncAllBtn" onclick="syncAll()">
                    <i class="fas fa-sync"></i> Sync All Pending
                </button>
            @endcan
            @can('admin.knowledges.create')
                <a href="{{ route('admin.knowledges.create') }}" class="btn btn-primary">Create New</a>
            @endcan
        </div>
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
                        <th>Title</th>
                        <th>Type</th>
                        <th>File</th>
                        <th>Status</th>
                        <th>Sync</th>
                        <th>Added At</th>
                        <th style="width: 200px">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($items as $item)
                        <tr id="knowledge-row-{{ $item->id }}">
                            <td>{{ $loop->iteration + ($items->currentPage() - 1) * $items->perPage() }}</td>
                            <td>{{ $item->title }}</td>
                            <td><span class="badge badge-info">{{ strtoupper($item->type) }}</span></td>
                            <td>
                                @if ($item->file_path)
                                    <a href="{{ Storage::url($item->file_path) }}" target="_blank">
                                        <i class="fas fa-file-download"></i> View File
                                    </a>
                                @else
                                    <span class="text-muted">No file</span>
                                @endif
                            </td>
                            <td>
                                @if ($item->is_active)
                                    <span class="badge badge-success">Active</span>
                                @else
                                    <span class="badge badge-danger">Inactive</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge {{ $item->sync_status_badge_class }}"
                                    id="sync-status-{{ $item->id }}" title="{{ $item->sync_error ?? '' }}">
                                    {{ ucfirst($item->sync_status ?? 'pending') }}
                                </span>
                                @if ($item->synced_at)
                                    <br><small class="text-muted"
                                        id="synced-at-{{ $item->id }}">{{ $item->synced_at->diffForHumans() }}</small>
                                @else
                                    <br><small class="text-muted" id="synced-at-{{ $item->id }}"></small>
                                @endif
                                @if ($item->sync_status === 'failed' && $item->sync_error)
                                    <br><small class="text-danger" id="sync-error-{{ $item->id }}"
                                        style="max-width: 200px; display: inline-block;">
                                        <i class="fas fa-exclamation-circle"></i> {{ Str::limit($item->sync_error, 50) }}
                                    </small>
                                @else
                                    <small class="text-danger d-none" id="sync-error-{{ $item->id }}"></small>
                                @endif
                            </td>
                            <td>{{ $item->created_at->format('d M Y H:i') }}</td>

                            <td>
                                <div class="btn-group">
                                    @can('admin.knowledges.update')
                                        <button type="button" class="btn btn-sm btn-info sync-btn"
                                            id="sync-btn-{{ $item->id }}" onclick="syncKnowledge({{ $item->id }})"
                                            title="Sync to Vector DB">
                                            <i class="fas fa-sync"></i>
                                        </button>
                                    @endcan
                                    @can('admin.knowledges.edit')
                                        <a href="{{ route('admin.knowledges.edit', $item) }}"
                                            class="btn btn-sm btn-warning">Edit</a>
                                    @endcan
                                    @can('admin.knowledges.destroy')
                                        <form action="{{ route('admin.knowledges.destroy', $item) }}" method="POST"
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
                            <td colspan="8" class="text-center">No knowledge found.</td>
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

@section('js')
    <script>
        // SweetAlert2 Toast notification
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
        });

        function showNotification(message, type = 'info') {
            const iconType = type === 'error' ? 'error' : type;
            Toast.fire({
                icon: iconType,
                title: message
            });
        }

        function syncKnowledge(id) {
            const btn = document.getElementById('sync-btn-' + id);
            const statusBadge = document.getElementById('sync-status-' + id);
            const syncedAt = document.getElementById('synced-at-' + id);
            const syncError = document.getElementById('sync-error-' + id);

            // Show loading state
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
            statusBadge.className = 'badge badge-info';
            statusBadge.textContent = 'Processing';
            if (syncError) {
                syncError.className = 'text-danger d-none';
                syncError.textContent = '';
            }

            fetch('{{ url('admin/knowledges') }}/' + id + '/sync', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    btn.disabled = false;
                    btn.innerHTML = '<i class="fas fa-sync"></i>';

                    if (data.success) {
                        statusBadge.className = 'badge badge-success';
                        statusBadge.textContent = 'Synced';
                        syncedAt.textContent = 'just now';
                        if (syncError) syncError.className = 'text-danger d-none';
                        showNotification(data.message, 'success');
                    } else {
                        statusBadge.className = 'badge badge-danger';
                        statusBadge.textContent = 'Failed';
                        statusBadge.title = data.message;
                        if (syncError) {
                            syncError.className = 'text-danger';
                            syncError.innerHTML = '<br><i class="fas fa-exclamation-circle"></i> ' + data.message
                                .substring(0, 80);
                            syncError.style.maxWidth = '200px';
                            syncError.style.display = 'inline-block';
                        }
                        showNotification(data.message, 'error');
                    }
                })
                .catch(error => {
                    btn.disabled = false;
                    btn.innerHTML = '<i class="fas fa-sync"></i>';
                    statusBadge.className = 'badge badge-danger';
                    statusBadge.textContent = 'Failed';
                    const errorMsg = 'Sync failed: ' + error.message;
                    if (syncError) {
                        syncError.className = 'text-danger';
                        syncError.innerHTML = '<br><i class="fas fa-exclamation-circle"></i> ' + errorMsg.substring(0,
                            80);
                        syncError.style.maxWidth = '200px';
                        syncError.style.display = 'inline-block';
                    }
                    showNotification(errorMsg, 'error');
                });
        }

        function syncAll() {
            const btn = document.getElementById('syncAllBtn');

            // Show loading state
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Syncing...';

            fetch('{{ route('admin.knowledges.sync-all') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    btn.disabled = false;
                    btn.innerHTML = '<i class="fas fa-sync"></i> Sync All Pending';

                    if (data.success) {
                        showNotification(data.message, 'success');
                    } else {
                        showNotification(data.message, 'warning');
                    }

                    // Reload page to show updated statuses
                    setTimeout(() => window.location.reload(), 1500);
                })
                .catch(error => {
                    btn.disabled = false;
                    btn.innerHTML = '<i class="fas fa-sync"></i> Sync All Pending';
                    showNotification('Sync failed: ' + error.message, 'error');
                });
        }
    </script>
@stop

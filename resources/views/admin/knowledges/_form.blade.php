<div class="form-group">
    <label for="title">Title</label>
    <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror"
        value="{{ old('title', $item->title ?? '') }}" required>
    @error('title')
        <span class="invalid-feedback">{{ $message }}</span>
    @enderror
</div>

<div class="form-group">
    <label for="type">Type</label>
    <select name="type" id="type" class="form-control @error('type') is-invalid @enderror" required>
        <option value="">-- Select Type --</option>
        @foreach ($types as $key => $label)
            <option value="{{ $key }}" {{ old('type', $item->type ?? '') == $key ? 'selected' : '' }}>
                {{ $label }}
            </option>
        @endforeach
    </select>
    @error('type')
        <span class="invalid-feedback">{{ $message }}</span>
    @enderror
</div>

<div class="form-group">
    <label for="file">File (PDF, Doc, Zip) - Max 10MB</label>
    <div class="custom-file">
        <input type="file" name="file" id="file"
            class="custom-file-input @error('file') is-invalid @enderror">
        <label class="custom-file-label" for="file">Choose file</label>
    </div>
    @if (isset($item) && $item->file_path)
        <small class="text-muted">Current file: <a href="{{ Storage::url($item->file_path) }}"
                target="_blank">{{ basename($item->file_path) }}</a></small>
    @endif
    @error('file')
        <span class="invalid-feedback d-block">{{ $message }}</span>
    @enderror
</div>

<div class="form-group">
    <label for="description">Description</label>
    <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror"
        rows="4">{{ old('description', $item->description ?? '') }}</textarea>
    @error('description')
        <span class="invalid-feedback">{{ $message }}</span>
    @enderror
</div>

<div class="form-group">
    <div class="custom-control custom-checkbox">
        <input type="hidden" name="is_active" value="0">
        <input type="checkbox" name="is_active" id="is_active" class="custom-control-input" value="1"
            {{ old('is_active', $item->is_active ?? true) ? 'checked' : '' }}>
        <label for="is_active" class="custom-control-label">Is Active</label>
    </div>
</div>

@if (isset($item) && $item->id)
    <div class="card card-outline card-secondary mt-3">
        <div class="card-header py-2">
            <h3 class="card-title"><i class="fas fa-sync"></i> RAG Sync Status</h3>
        </div>
        <div class="card-body py-2">
            <div class="row">
                <div class="col-md-4">
                    <strong>Status:</strong>
                    <span class="badge {{ $item->sync_status_badge_class }}">
                        {{ ucfirst($item->sync_status ?? 'pending') }}
                    </span>
                </div>
                <div class="col-md-4">
                    <strong>Last Synced:</strong>
                    {{ $item->synced_at ? $item->synced_at->format('d M Y H:i') : 'Never' }}
                </div>
                <div class="col-md-4">
                    @if ($item->sync_error)
                        <strong class="text-danger">Error:</strong>
                        <small class="text-danger">{{ Str::limit($item->sync_error, 50) }}</small>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endif

@push('js')
    <script>
        document.querySelector('.custom-file-input').addEventListener('change', function(e) {
            var fileName = e.target.files[0].name;
            var nextSibling = e.target.nextElementSibling;
            nextSibling.innerText = fileName;
        });
    </script>
@endpush

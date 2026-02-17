<div class="form-group">
    <label>Permission Name</label>
    <input name="name" class="form-control" value="{{ old('name', $permission->name ?? '') }}" required>
    <small class="text-muted">Contoh custom: <code>feature.export</code> / <code>reports.view</code></small>
</div>

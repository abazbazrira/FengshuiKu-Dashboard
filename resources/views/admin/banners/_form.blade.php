<div class="form-group">
    <label>Type</label>
    <select name="type" class="form-control">
        @foreach ($types as $key => $value)
            <option value="{{ $key }}" {{ old('type', $item->type ?? '') == $key ? 'selected' : '' }}>
                {{ $value }}
            </option>
        @endforeach
    </select>
</div>
<div class="form-group">
    <label>Image</label>
    @php
        $current = old('image', $item->image ?? null);
        $isUrl = is_string($current) && (str_starts_with($current, 'http://') || str_starts_with($current, 'https://'));
        $src = $current ? ($isUrl ? $current : asset('storage/' . ltrim($current, '/'))) : null;
    @endphp

    @if ($src)
        <div class="mb-2">
            <img src="{{ $src }}" alt="preview" style="max-height:120px;border-radius:8px;">
            <div class="text-muted mt-1" style="font-size:12px;">{{ $current }}</div>
        </div>
    @endif

    <input type="file" name="image" class="form-control-file" accept="image/*">
    <small class="text-muted">Upload JPG/PNG/WebP. (contoh max 2MB)</small>
</div>
<div class="form-group">
    <label>Link</label>
    <input type="text" name="link" class="form-control" value="{{ old('link', $item->link ?? '') }}">
</div>

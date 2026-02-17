<div class="form-group">
    <label for="key">Key <span class="text-danger">*</span></label>
    <input type="text" name="key" id="key" class="form-control @error('key') is-invalid @enderror"
        value="{{ old('key', $item->key ?? '') }}" required>
    <small class="text-muted">Unique identifier (e.g., "fengshui_master_v1")</small>
    @error('key')
        <span class="invalid-feedback">{{ $message }}</span>
    @enderror
</div>

<div class="form-group">
    <label for="name">Name <span class="text-danger">*</span></label>
    <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror"
        value="{{ old('name', $item->name ?? '') }}" required>
    @error('name')
        <span class="invalid-feedback">{{ $message }}</span>
    @enderror
</div>

<div class="form-group">
    <label for="config_type">Config Type <span class="text-danger">*</span></label>
    <select name="config_type" id="config_type" class="form-control @error('config_type') is-invalid @enderror"
        required>
        <option value="">-- Select Type --</option>
        @foreach ($configTypes as $key => $label)
            <option value="{{ $key }}"
                {{ old('config_type', $item->config_type ?? '') == $key ? 'selected' : '' }}>
                {{ $label }}
            </option>
        @endforeach
    </select>
    @error('config_type')
        <span class="invalid-feedback">{{ $message }}</span>
    @enderror
</div>

<div class="form-group">
    <label for="description">Description</label>
    <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror"
        rows="2">{{ old('description', $item->description ?? '') }}</textarea>
    @error('description')
        <span class="invalid-feedback">{{ $message }}</span>
    @enderror
</div>

<div class="form-group" id="value-field">
    <label for="value">Value (Text)</label>
    <textarea name="value" id="value" class="form-control @error('value') is-invalid @enderror" rows="8">{{ old('value', $item->value ?? '') }}</textarea>
    <small class="text-muted">For system prompts or simple text values</small>
    @error('value')
        <span class="invalid-feedback">{{ $message }}</span>
    @enderror
</div>

<div class="form-group" id="json-value-field">
    <label for="json_value">JSON Value</label>
    <textarea name="json_value" id="json_value" class="form-control @error('json_value') is-invalid @enderror"
        rows="10"
        style="font-family: 'Courier New', Consolas, monospace; font-size: 13px; background-color: #ffffff; color: #000000; border-radius: 4px;"
        placeholder='{
    "model": "gpt-4o",
    "temperature": 0.7,
    "max_tokens": 2048
}'>{{ old('json_value', isset($item->json_value) ? json_encode($item->json_value, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) : '') }}</textarea>
    <div class="d-flex justify-content-between mt-1">
        <small class="text-muted">
            <i class="fas fa-info-circle"></i>
            <strong>Model Setting:</strong> model, temperature, max_tokens |
            <strong>Context Type:</strong> system_prompt_key, model_setting_key
        </small>
        <button type="button" class="btn btn-xs btn-outline-secondary" id="format-json-btn">
            <i class="fas fa-code"></i> Format JSON
        </button>
    </div>
    <div id="json-error" class="text-danger mt-1" style="display: none;">
        <i class="fas fa-exclamation-triangle"></i> <span></span>
    </div>
    @error('json_value')
        <span class="invalid-feedback d-block">{{ $message }}</span>
    @enderror
</div>

<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <div class="custom-control custom-checkbox mt-4">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" id="is_active" class="custom-control-input" value="1"
                    {{ old('is_active', $item->is_active ?? true) ? 'checked' : '' }}>
                <label for="is_active" class="custom-control-label">Is Active</label>
            </div>
        </div>
    </div>
</div>

@push('js')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const configTypeSelect = document.getElementById('config_type');
            const valueField = document.getElementById('value-field');
            const jsonValueField = document.getElementById('json-value-field');
            const jsonTextarea = document.getElementById('json_value');
            const formatBtn = document.getElementById('format-json-btn');
            const jsonError = document.getElementById('json-error');

            function toggleFields() {
                const selectedType = configTypeSelect.value;

                // System Prompt: only text value
                if (selectedType === 'system_prompt') {
                    valueField.style.display = 'block';
                    jsonValueField.style.display = 'none';
                }
                // Model Setting: only JSON value
                else if (selectedType === 'model_setting') {
                    valueField.style.display = 'none';
                    jsonValueField.style.display = 'block';
                }
                // Context Type or others: show both
                else {
                    valueField.style.display = 'block';
                    jsonValueField.style.display = 'block';
                }
            }

            // Format JSON button
            formatBtn.addEventListener('click', function() {
                try {
                    const value = jsonTextarea.value.trim();
                    if (value) {
                        const parsed = JSON.parse(value);
                        jsonTextarea.value = JSON.stringify(parsed, null, 4);
                        jsonError.style.display = 'none';
                        jsonTextarea.style.borderColor = '#28a745';
                    }
                } catch (e) {
                    jsonError.querySelector('span').textContent = 'Invalid JSON: ' + e.message;
                    jsonError.style.display = 'block';
                    jsonTextarea.style.borderColor = '#dc3545';
                }
            });

            // Validate on blur
            jsonTextarea.addEventListener('blur', function() {
                const value = jsonTextarea.value.trim();
                if (value) {
                    try {
                        JSON.parse(value);
                        jsonError.style.display = 'none';
                        jsonTextarea.style.borderColor = '#28a745';
                    } catch (e) {
                        jsonError.querySelector('span').textContent = 'Invalid JSON: ' + e.message;
                        jsonError.style.display = 'block';
                        jsonTextarea.style.borderColor = '#dc3545';
                    }
                } else {
                    jsonError.style.display = 'none';
                    jsonTextarea.style.borderColor = '';
                }
            });

            configTypeSelect.addEventListener('change', toggleFields);
            toggleFields(); // Initial state
        });
    </script>
@endpush

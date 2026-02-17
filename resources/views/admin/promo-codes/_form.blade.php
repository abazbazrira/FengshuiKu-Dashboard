<div class="form-group">
    <label>Code</label>
    <input type="text" name="code" class="form-control" value="{{ old('code', $item->code ?? '') }}">
</div>
<div class="form-group">
    <label>Name</label>
    <input type="text" name="name" class="form-control" value="{{ old('name', $item->name ?? '') }}">
</div>
<div class="form-group">
    <label>Description</label>
    <textarea name="description" class="form-control" rows="4">{{ old('description', $item->description ?? '') }}</textarea>
</div>
<div class="form-group">
    <label>Discount Type</label>
    <select name="discount_type" class="form-control">
        @foreach ($discountTypes as $discountValue => $discountLabel)
            <option value="{{ $discountValue }}" @selected(old('discount_type', $item->discount_type ?? '') == $discountValue)>{{ $discountLabel }}</option>
        @endforeach
    </select>
</div>
<div class="form-group">
    <label>Discount Value</label>
    <input type="number" name="discount_value" class="form-control"
        value="{{ old('discount_value', $item->discount_value ?? '') }}">
</div>
<div class="form-group">
    <label>Max Discount</label>
    <input type="number" name="max_discount" class="form-control"
        value="{{ old('max_discount', $item->max_discount ?? '') }}">
</div>
<div class="form-group">
    <label>Min Subtotal</label>
    <input type="number" name="min_subtotal" class="form-control"
        value="{{ old('min_subtotal', $item->min_subtotal ?? '') }}">
</div>
<div class="form-group">
    <div class="custom-control custom-checkbox">
        <input type="hidden" name="is_active" value="0">
        <input type="checkbox" class="custom-control-input" id="is_active" name="is_active" value="1"
            @checked(old('is_active', $item->is_active ?? false))>
        <label class="custom-control-label" for="is_active">Is Active</label>
    </div>
</div>
<div class="form-group">
    <label>Start At</label>
    @php $cfg_start_at = ['format' => 'YYYY-MM-DD']; @endphp
    <x-adminlte-input-date name="start_at" :config="$cfg_start_at" placeholder="Choose date..."
        value="{{ old('start_at', $item->start_at ?? '') }}" />
</div>
<div class="form-group">
    <label>End At</label>
    @php $cfg_end_at = ['format' => 'YYYY-MM-DD']; @endphp
    <x-adminlte-input-date name="end_at" :config="$cfg_end_at" placeholder="Choose date..."
        value="{{ old('end_at', $item->end_at ?? '') }}" />
</div>
<div class="form-group">
    <label>Usage Limit Total</label>
    <input type="number" name="usage_limit_total" class="form-control"
        value="{{ old('usage_limit_total', $item->usage_limit_total ?? '') }}">
</div>
<div class="form-group">
    <label>Usage Limit Per User</label>
    <input type="number" name="usage_limit_per_user" class="form-control"
        value="{{ old('usage_limit_per_user', $item->usage_limit_per_user ?? '') }}">
</div>

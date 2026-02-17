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
    <label>Price Amount</label>
    <input type="number" name="price_amount" class="form-control"
        value="{{ old('price_amount', $item->price_amount ?? '') }}">
</div>
<div class="form-group">
    <label>Billing Period</label>
    <select name="billing_period" class="form-control">
        @foreach ($billingPeriods as $periodValue => $periodLabel)
            <option value="{{ $periodValue }}" @selected(old('billing_period', $item->billing_period ?? '') == $periodValue)>{{ $periodLabel }}</option>
        @endforeach
    </select>
</div>
<div class="form-group">
    <label>Duration</label>
    <input type="number" name="duration" class="form-control" value="{{ old('duration', $item->duration ?? '') }}">
</div>
<div class="form-group">
    <label>Message Quota</label>
    <input type="number" name="message_quota" class="form-control"
        value="{{ old('message_quota', $item->message_quota ?? '') }}">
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
    <label>Sort Order</label>
    <input type="number" name="sort_order" class="form-control"
        value="{{ old('sort_order', $item->sort_order ?? '') }}">
</div>

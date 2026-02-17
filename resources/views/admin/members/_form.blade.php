<div class="form-group">
    <label>Firebase Uid</label>
    <input type="text" name="firebase_uid" class="form-control"
        value="{{ old('firebase_uid', $item->firebase_uid ?? '') }}">
</div>
<div class="form-group">
    <label>Email</label>
    <input type="text" name="email" class="form-control" value="{{ old('email', $item->email ?? '') }}">
</div>
<div class="form-group">
    <label>Full Name</label>
    <input type="text" name="full_name" class="form-control" value="{{ old('full_name', $item->full_name ?? '') }}">
</div>
<div class="form-group">
    <label>Avatar Url</label>
    <textarea name="avatar_url" class="form-control" rows="4">{{ old('avatar_url', $item->avatar_url ?? '') }}</textarea>
</div>
<div class="form-group">
    <label>Auth Provider</label>
    <input type="text" name="auth_provider" class="form-control"
        value="{{ old('auth_provider', $item->auth_provider ?? '') }}">
</div>
<div class="form-group">
    <label>Trial Message Limit</label>
    <input type="number" name="trial_message_limit" class="form-control"
        value="{{ old('trial_message_limit', $item->trial_message_limit ?? '') }}">
</div>
<div class="form-group">
    <label>Trial Message Used</label>
    <input type="number" name="trial_message_used" class="form-control"
        value="{{ old('trial_message_used', $item->trial_message_used ?? '') }}">
</div>
<div class="form-group">
    <label>Trial Ended At</label>
    @php $cfg_trial_ended_at = ['format' => 'YYYY-MM-DD HH:mm:ss']; @endphp
    <x-adminlte-input-date name="trial_ended_at" :config="$cfg_trial_ended_at" placeholder="Choose date & time..."
        value="{{ old('trial_ended_at', $item->trial_ended_at ?? '') }}" />
</div>
<div class="form-group">
    <div class="custom-control custom-checkbox">
        <input type="hidden" name="is_premium" value="0">
        <input type="checkbox" class="custom-control-input" id="is_premium" name="is_premium" value="1"
            @checked(old('is_premium', $item->is_premium ?? false))>
        <label class="custom-control-label" for="is_premium">Is Premium</label>
    </div>
</div>
<div class="form-group">
    <label>Last Login At</label>
    @php $cfg_last_login_at = ['format' => 'YYYY-MM-DD HH:mm:ss']; @endphp
    <x-adminlte-input-date name="last_login_at" :config="$cfg_last_login_at" placeholder="Choose date & time..."
        value="{{ old('last_login_at', $item->last_login_at ?? '') }}" />
</div>

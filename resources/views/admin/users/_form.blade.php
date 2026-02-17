@php
    $selectedRoles = old('roles', isset($user) ? $user->roles->pluck('name')->all() : []);
@endphp

<div class="form-group">
    <label>Name</label>
    <input name="name" class="form-control" value="{{ old('name', $user->name ?? '') }}" required>
</div>

<div class="form-group">
    <label>Email</label>
    <input name="email" type="email" class="form-control" value="{{ old('email', $user->email ?? '') }}" required>
</div>

<div class="form-group">
    <label>Password @if (isset($user))
            <small class="text-muted">(kosongkan jika tidak diubah)</small>
        @endif
    </label>
    <input name="password" type="password" class="form-control" value="">
</div>

<div class="form-group">
    <label>Avatar URL</label>
    <input name="avatar_url" class="form-control" value="{{ old('avatar_url', $user->avatar_url ?? '') }}">
</div>

<div class="form-row">
    <div class="form-group col-md-6">
        <label>Theme</label>
        <input name="theme" class="form-control" value="{{ old('theme', $user->theme ?? 'default') }}">
    </div>
    <div class="form-group col-md-6">
        <label>Theme Color</label>
        <input name="theme_color" class="form-control" value="{{ old('theme_color', $user->theme_color ?? '') }}">
    </div>
</div>

<div class="form-group">
    <label>Roles</label>
    <select name="roles[]" class="form-control select2" multiple>
        @foreach ($roles as $role)
            <option value="{{ $role->name }}" @selected(in_array($role->name, $selectedRoles))>
                {{ $role->name }}
            </option>
        @endforeach
    </select>

    <small class="text-muted">Gunakan Ctrl / Cmd untuk multi-select.</small>
</div>

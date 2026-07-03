@csrf

<div class="form-grid">
    <label class="admin-field" for="full_name">
        <span>Full Name</span>
        <input id="full_name" type="text" name="full_name" value="{{ old('full_name', $user->full_name ?? '') }}" required>
        @error('full_name')
            <strong>{{ $message }}</strong>
        @enderror
    </label>

    <label class="admin-field" for="username">
        <span>Username</span>
        <input id="username" type="text" name="username" value="{{ old('username', $user->username ?? '') }}" required>
        @error('username')
            <strong>{{ $message }}</strong>
        @enderror
    </label>

    <label class="admin-field" for="contact_number">
        <span>Phone Number</span>
        <input id="contact_number" type="text" name="contact_number" value="{{ old('contact_number', $user->contact_number ?? '') }}">
        @error('contact_number')
            <strong>{{ $message }}</strong>
        @enderror
    </label>

    <label class="admin-field" for="role">
        <span>Role</span>
        <select id="role" name="role" required>
            @foreach ($roles as $role)
                <option value="{{ $role }}" @selected(old('role', $user->role ?? '') === $role)>{{ $role }}</option>
            @endforeach
        </select>
        @error('role')
            <strong>{{ $message }}</strong>
        @enderror
    </label>

    <label class="admin-field" for="password">
        <span>Password</span>
        <input id="password" type="password" name="password" @if (! isset($user)) required @endif>
        @isset($user)
            <small>Leave blank to keep the current password.</small>
        @endisset
        @error('password')
            <strong>{{ $message }}</strong>
        @enderror
    </label>

    <label class="admin-field" for="password_confirmation">
        <span>Confirm Password</span>
        <input id="password_confirmation" type="password" name="password_confirmation" @if (! isset($user)) required @endif>
    </label>
</div>

<label class="switch-field">
    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $user->is_active ?? true))>
    <span>Active account</span>
</label>

<div class="form-actions">
    <a class="secondary-button" href="{{ route('users.index') }}">Cancel</a>
    <button class="primary-button" type="submit">{{ $submitLabel }}</button>
</div>

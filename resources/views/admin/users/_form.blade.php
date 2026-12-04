@csrf
<div class="grid gap-5 sm:grid-cols-2">
    <div>
        <label for="name" class="label">Nama</label>
        <input id="name" name="name" value="{{ old('name', $user->name) }}" class="input @error('name') input-error @enderror">
        @error('name') <p class="error-text">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="email" class="label">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" class="input @error('email') input-error @enderror">
        @error('email') <p class="error-text">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="phone" class="label">No. HP</label>
        <input id="phone" name="phone" value="{{ old('phone', $user->phone) }}" class="input @error('phone') input-error @enderror">
        @error('phone') <p class="error-text">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="role" class="label">Role</label>
        <select id="role" name="role" class="input @error('role') input-error @enderror">
            <option value="wisatawan" @selected(old('role', $user->role) === 'wisatawan')>Wisatawan</option>
            <option value="admin" @selected(old('role', $user->role) === 'admin')>Admin</option>
        </select>
        @error('role') <p class="error-text">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="password" class="label">Password {{ $user->exists ? '(kosongkan jika tidak diganti)' : '' }}</label>
        <input id="password" type="password" name="password" autocomplete="new-password" class="input @error('password') input-error @enderror">
        @error('password') <p class="error-text">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="password_confirmation" class="label">Ulangi password</label>
        <input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" class="input">
    </div>
</div>
@include('partials.form-actions', ['back' => route('admin.users.index')])

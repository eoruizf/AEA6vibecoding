@csrf
<div class="form-grid">
    <div class="form-span">
        <label for="admin-user-name">Nombre</label>
        <input id="admin-user-name" name="name" value="{{ old('name', $user->name ?? '') }}" autocomplete="name" required>
    </div>
    <div class="form-span">
        <label for="admin-user-email">Correo electrónico</label>
        <input id="admin-user-email" type="email" name="email" value="{{ old('email', $user->email ?? '') }}" autocomplete="email" required>
    </div>
    <div>
        <label for="admin-user-password">Contraseña {{ isset($user) ? '(déjala vacía para no cambiarla)' : '' }}</label>
        <input id="admin-user-password" type="password" name="password" autocomplete="new-password" @unless(isset($user)) required @endunless>
    </div>
    <div>
        <label for="admin-user-role">Rol</label>
        <select id="admin-user-role" name="role" required>
            @foreach(\App\Models\User::ROLES as $role)
                <option value="{{ $role }}" @selected(old('role', $user->role ?? 'user') === $role)>{{ $role === 'admin' ? 'Administrador' : 'Usuario' }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label for="admin-user-phone">Teléfono de contacto</label>
        <input id="admin-user-phone" name="contact_phone" type="tel" value="{{ old('contact_phone', $user->contact_phone ?? '') }}">
    </div>
    <div>
        <label for="admin-user-contact-email">Correo de contacto</label>
        <input id="admin-user-contact-email" type="email" name="contact_email" value="{{ old('contact_email', $user->contact_email ?? '') }}">
    </div>
    <div class="form-span form-actions">
        <button class="btn btn-primary-action" type="submit"><i class="bi bi-check-lg" aria-hidden="true"></i> Guardar cambios</button>
        <a class="btn btn-gray" href="{{ route('admin.users.index') }}">Cancelar</a>
    </div>
</div>
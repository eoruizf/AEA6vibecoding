@extends('layouts.app')
@section('title', 'Perfil')
@section('content')
<section class="card form-page">
    <span class="eyebrow">Tu cuenta</span>
    <h1>Editar perfil</h1>
    <p class="page-lead">Mantén tus datos de contacto actualizados. Solo se mostrarán públicamente los datos que la aplicación ya utiliza.</p>
    <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
    @csrf @method('PUT')

        <div class="profile-edit-photo">
            <x-avatar :user="$user" :size="80" />
            <div>
                <label for="profile-photo">Foto de perfil (máx. 2 MB)</label>
                <input id="profile-photo" type="file" name="photo" accept="image/jpeg,image/png,image/webp">
                @if($user->photo)
                    <label for="remove-photo">
                        <input id="remove-photo" type="checkbox" name="remove_photo" value="1"> Eliminar foto actual
                    </label>
                @endif
            </div>
        </div>
        <label for="profile-name">Nombre</label>
        <input id="profile-name" name="name" value="{{ old('name', $user->name) }}" autocomplete="name" required>
        <label for="profile-email">Correo electrónico</label>
        <input id="profile-email" type="email" name="email" value="{{ old('email', $user->email) }}" autocomplete="email" required>
        <label for="profile-phone">Teléfono de contacto</label>
        <input id="profile-phone" name="contact_phone" type="tel" value="{{ old('contact_phone', $user->contact_phone) }}" autocomplete="tel">
        <label for="profile-contact-email">Correo de contacto</label>
        <input id="profile-contact-email" type="email" name="contact_email" value="{{ old('contact_email', $user->contact_email) }}">
        <label for="profile-password">Nueva contraseña <span class="muted">(déjala vacía para no cambiarla)</span></label>
        <input id="profile-password" type="password" name="password" autocomplete="new-password">
        <label for="profile-password-confirmation">Confirmar contraseña</label>
        <input id="profile-password-confirmation" type="password" name="password_confirmation" autocomplete="new-password">
        <div class="form-actions">
            <button class="btn btn-primary-action" type="submit"><i class="bi bi-check-lg" aria-hidden="true"></i> Guardar cambios</button>
            <a class="btn btn-gray" href="{{ route('dashboard') }}">Cancelar</a>
        </div>
    </form>
</section>
@endsection
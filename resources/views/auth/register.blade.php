@extends('layouts.app')
@section('title', 'Registro')
@section('content')
<section class="card form-page form-page--narrow">
    <span class="eyebrow">Únete a la comunidad</span>
    <h1>Crear cuenta</h1>
    <p class="page-lead">Crea tu perfil para conectar con personas y descubrir recursos para tu perro.</p>
    <form method="POST" action="{{ route('register') }}">
        @csrf
        <label for="register-name">Nombre</label>
        <input id="register-name" name="name" value="{{ old('name') }}" autocomplete="name" required>
        <label for="register-email">Correo electrónico</label>
        <input id="register-email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" required>
        <label for="register-password">Contraseña</label>
        <input id="register-password" type="password" name="password" autocomplete="new-password" required>
        <label for="register-password-confirmation">Confirmar contraseña</label>
        <input id="register-password-confirmation" type="password" name="password_confirmation" autocomplete="new-password" required>
        <label for="register-phone">Teléfono de contacto <span class="muted">(opcional)</span></label>
        <input id="register-phone" name="contact_phone" type="tel" value="{{ old('contact_phone') }}" autocomplete="tel">
        <label for="register-contact-email">Correo de contacto <span class="muted">(opcional)</span></label>
        <input id="register-contact-email" type="email" name="contact_email" value="{{ old('contact_email') }}">
        <div class="form-actions">
            <button class="btn btn-primary-action" type="submit"><i class="bi bi-person-plus" aria-hidden="true"></i> Crear cuenta</button>
        </div>
    </form>
</section>
@endsection
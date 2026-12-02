@extends('layouts.app')
@section('title', 'Iniciar sesión')
@section('content')
<section class="card form-page form-page--narrow">
    <span class="eyebrow">Qué bueno verte</span>
    <h1>Iniciar sesión</h1>
    <p class="page-lead">Accede para gestionar tus anuncios, guardar favoritos y conectar con la comunidad.</p>
    <form method="POST" action="{{ route('login') }}">
        @csrf
        <label for="login-email">Correo electrónico</label>
        <input id="login-email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" required autofocus>
        <label for="login-password">Contraseña</label>
        <input id="login-password" type="password" name="password" autocomplete="current-password" required>
        <label for="login-remember"><input id="login-remember" type="checkbox" name="remember"> Recordarme</label>
        <div class="form-actions auth-actions">
            <button class="btn btn-primary-action" type="submit"><i class="bi bi-box-arrow-in-right" aria-hidden="true"></i> Entrar</button>
            <a class="text-link" href="{{ route('register') }}">Crear una cuenta</a>
        </div>
    </form>
</section>
@endsection
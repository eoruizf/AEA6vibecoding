<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#235a43">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="@yield('meta_description', 'PawCare: plataforma para cuidar perros, descubrir adopciones, eventos y servicios veterinarios.')">
    <title>@yield('title', 'PawCare | Cuidado y adopción responsable')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/pawcare.css') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body>
<div class="app-shell">
    <a class="skip-link" href="#main-content">Saltar al contenido</a>

    <header class="site-header">
        <div class="nav-shell">
            <a class="brand" href="{{ route('home') }}" aria-label="PawCare, inicio">
                <span class="brand-mark" aria-hidden="true">🐾</span>
                <span>PawCare</span>
            </a>

            <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="main-navigation">
                <span class="nav-toggle-icon" aria-hidden="true">☰</span>
                <span>Menú</span>
            </button>

            <div class="nav-panel" id="main-navigation">
                <nav class="primary-nav" aria-label="Servicios principales">
                    <a class="nav-link {{ request()->routeIs('adoption-dogs.*') ? 'is-active' : '' }}" href="{{ route('adoption-dogs.index') }}">Adopciones</a>
                    <a class="nav-link {{ request()->routeIs('events.*') ? 'is-active' : '' }}" href="{{ route('events.index') }}">Eventos</a>
                    <a class="nav-link {{ request()->routeIs('parks.*') ? 'is-active' : '' }}" href="{{ route('parks.index') }}">Parques</a>
                    <a class="nav-link {{ request()->routeIs('veterinary-centers.*') ? 'is-active' : '' }}" href="{{ route('veterinary-centers.index') }}">Veterinarios</a>
                    <a class="nav-link {{ request()->routeIs('map.index') ? 'is-active' : '' }}" href="{{ route('map.index') }}">Mapa</a>
                </nav>

                @auth
                    <nav class="member-nav" aria-label="Mi PawCare">
                        <a class="nav-link {{ request()->routeIs('dashboard') ? 'is-active' : '' }}" href="{{ route('dashboard') }}">Inicio</a>
                        <a class="nav-link {{ request()->routeIs('adoption-requests.*') ? 'is-active' : '' }}" href="{{ route('adoption-requests.sent') }}">Solicitudes</a>
                        <a class="nav-link {{ request()->routeIs('dogs.*') ? 'is-active' : '' }}" href="{{ route('dogs.index') }}">Mis perros</a>
                        <a class="nav-link {{ request()->routeIs('favorites.*') ? 'is-active' : '' }}" href="{{ route('favorites.index') }}">Favoritos</a>
                        @if(auth()->user()->isAdmin())
                            <a class="nav-admin-link {{ request()->routeIs('admin.users.*') ? 'is-active' : '' }}" href="{{ route('admin.users.index') }}">Administración</a>
                        @endif
                    </nav>
                    <div class="nav-actions">
                        <details class="nav-account">
                            <summary aria-label="Abrir menú de usuario">
                                <i class="bi bi-person-circle" aria-hidden="true"></i>
                            </summary>
                            <div class="account-menu">
                                <div class="account-menu-header">
                                    <x-avatar :user="auth()->user()" :size="44" />
                                    <span class="account-menu-name">{{ auth()->user()->name }}</span>
                                </div>
                                <a href="{{ route('users.show', auth()->user()) }}"><i class="bi bi-person" aria-hidden="true"></i> Mi perfil público</a>
                                <a href="{{ route('profile.edit') }}"><i class="bi bi-pencil" aria-hidden="true"></i> Editar perfil</a>
                                @if(auth()->user()->isAdmin())
                                    <a href="{{ route('admin.users.index') }}"><i class="bi bi-people" aria-hidden="true"></i> Gestionar usuarios</a>
                                @endif
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit"><i class="bi bi-box-arrow-right" aria-hidden="true"></i> Cerrar sesión</button>
                                </form>
                            </div>
                        </details>
                    </div>
                @else
                    <div class="nav-actions">
                        <a class="nav-login" href="{{ route('login') }}">Iniciar sesión</a>
                        <a class="btn btn-small nav-register" href="{{ route('register') }}">Crear cuenta</a>
                    </div>
                @endauth
            </div>
        </div>
    </header>

    <main class="app-main" id="main-content" tabindex="-1">
        <div id="toast-container" class="toast-container" role="region" aria-label="Notificaciones"></div>
        @if(session('success'))
            <div class="alert alert-success" role="status" aria-live="polite">
                <span aria-hidden="true">✓</span>
                <div>{{ session('success') }}</div>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-error" role="alert" aria-live="assertive">
                <span aria-hidden="true">!</span>
                <div>{{ session('error') }}</div>
            </div>
        @endif
        @if($errors->any())
            <div class="alert alert-error" role="alert" aria-live="assertive">
                <span aria-hidden="true">!</span>
                <div>
                    <strong>Revisa los datos indicados:</strong>
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="footer-inner">
            <p><strong>PawCare</strong> · Una comunidad para cuidar mejor.</p>
            <nav class="footer-links" aria-label="Enlaces del pie de página">
                <a href="{{ route('adoption-dogs.index') }}">Adopciones</a>
                <a href="{{ route('events.index') }}">Eventos</a>
                <a href="{{ route('parks.index') }}">Parques</a>
                <a href="{{ route('veterinary-centers.index') }}">Veterinarios</a>
                <a href="{{ route('map.index') }}">Mapa</a>
            </nav>
        </div>
    </footer>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>

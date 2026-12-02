@extends('layouts.app')
@section('title', 'Mi espacio')
@section('content')
<section class="page-heading">
    <div>
        <span class="eyebrow">Tu PawCare</span>
        <h1>Hola, {{ $user->name }}</h1>
        <p>Un resumen de tu actividad y accesos rápidos para seguir cuidando.</p>
    </div>
    <a class="btn btn-outline" href="{{ route('users.show', $user) }}">Ver perfil público</a>
</section>

<section class="dashboard-grid" aria-label="Resumen de actividad">
    <article class="stat-card">
        <strong>{{ $activity['dogs'] }}</strong>
        <span>Perros en mi perfil</span>
    </article>
    <article class="stat-card">
        <strong>{{ $activity['adoptionListings'] }}</strong>
        <span>Anuncios de adopción</span>
    </article>
    <article class="stat-card">
        <strong>{{ $activity['sentRequests'] }}</strong>
        <span>Solicitudes enviadas · {{ $activity['pendingSentRequests'] }} pendientes</span>
    </article>
    <article class="stat-card">
        <strong>{{ $activity['receivedRequests'] }}</strong>
        <span>Solicitudes recibidas · {{ $activity['pendingReceivedRequests'] }} pendientes</span>
    </article>
    <article class="stat-card">
        <strong>{{ $activity['favorites'] }}</strong>
        <span>Elementos guardados</span>
    </article>
</section>

<section class="section-block">
    <div class="section-heading">
        <div>
            <span class="eyebrow">Accesos rápidos</span>
            <h2>¿Qué te gustaría hacer?</h2>
        </div>
    </div>
    <div class="card-grid">
        <a class="service-card service-card-primary" href="{{ route('adoption-dogs.create') }}">
            <span class="service-icon" aria-hidden="true">🐕</span>
            <h3>Publicar para adopción</h3>
            <p>Comparte un anuncio y ayuda a encontrar un hogar.</p>
        </a>
        <a class="service-card" href="{{ route('dogs.create') }}">
            <span class="service-icon" aria-hidden="true">＋</span>
            <h3>Añadir un perro</h3>
            <p>Guarda la información de tus perros en tu perfil.</p>
        </a>
        <a class="service-card" href="{{ route('adoption-requests.sent') }}">
            <span class="service-icon" aria-hidden="true">💌</span>
            <h3>Seguir mis solicitudes</h3>
            <p>Consulta el estado de tus solicitudes de adopción.</p>
        </a>
        <a class="service-card" href="{{ route('favorites.index') }}">
            <span class="service-icon" aria-hidden="true">☆</span>
            <h3>Ver mis favoritos</h3>
            <p>Vuelve a los lugares, perros y eventos que guardaste.</p>
        </a>
    </div>
</section>

<section class="section-block">
    <div class="section-heading">
        <div>
            <span class="eyebrow">Actividad reciente</span>
            <h2>Mis solicitudes</h2>
        </div>
        <a href="{{ route('adoption-requests.sent') }}">Ver todas</a>
    </div>
    @if($recentRequests->isEmpty())
        <div class="empty-state">
            <span class="empty-state-icon" aria-hidden="true">🐾</span>
            <h3>Aún no has enviado solicitudes</h3>
            <p>Cuando encuentres un perro que encaje contigo, podrás contactar con la persona responsable desde su anuncio.</p>
            <a class="btn btn-outline" href="{{ route('adoption-dogs.index') }}">Explorar perros</a>
        </div>
    @else
        <div class="grid">
            @foreach($recentRequests as $adoptionRequest)
                <article class="item">
                    <div class="body">
                        <h3>{{ $adoptionRequest->adoptionDog?->name ?? 'Anuncio no disponible' }}</h3>
                        <p class="muted">Enviada el {{ $adoptionRequest->created_at->format('d/m/Y') }}</p>
                        <p><span class="badge {{ $adoptionRequest->status_class }}">{{ $adoptionRequest->status_label }}</span></p>
                        @if($adoptionRequest->adoptionDog)
                            <a class="btn btn-outline btn-small" href="{{ route('adoption-dogs.show', $adoptionRequest->adoptionDog) }}">Ver anuncio</a>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</section>

@if($user->isAdmin())
    <section class="section-block">
        <div class="section-heading">
            <div>
                <span class="eyebrow">Administración</span>
                <h2>Herramientas de gestión</h2>
                <p>Accesos disponibles según los permisos de tu cuenta.</p>
            </div>
        </div>
        <div class="hero-actions">
            <a class="btn btn-outline" href="{{ route('admin.users.index') }}">Gestionar usuarios</a>
            <a class="btn btn-outline" href="{{ route('parks.index') }}">Gestionar parques</a>
            <a class="btn btn-outline" href="{{ route('veterinary-centers.index') }}">Gestionar centros</a>
            <a class="btn btn-outline" href="{{ route('events.index') }}">Ver eventos</a>
        </div>
    </section>
@endif
@endsection

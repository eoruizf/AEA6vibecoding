@extends('layouts.app')
@section('title', 'PawCare | Cuidado y adopción responsable')
@section('content')
<section class="hero" aria-labelledby="home-title">
    <div>
        <span class="eyebrow">Cuidado, adopción y comunidad</span>
        <h1 id="home-title">Una vida mejor empieza cuidando juntos.</h1>
        <p>Encuentra perros que buscan familia, descubre actividades para compartir y localiza servicios para su bienestar.</p>
        <div class="hero-actions">
            <a class="btn btn-primary-action" href="{{ route('adoption-dogs.index') }}"><i class="bi bi-heart-fill" aria-hidden="true"></i> Explorar adopciones</a>
            <a class="btn btn-outline" href="{{ route('events.index') }}">Descubrir eventos</a>
        </div>
    </div>
    <div class="hero-art" aria-hidden="true">
        <div class="hero-art-inner">🐾</div>
    </div>
</section>

<section class="section-block" aria-labelledby="services-title">
    <div class="section-heading">
        <div>
            <span class="eyebrow">Explora PawCare</span>
            <h2 id="services-title">Todo lo que compartimos por su bienestar</h2>
            <p>Accede a los servicios y espacios que ya forman parte de la comunidad.</p>
        </div>
    </div>
    <div class="card-grid">
        <a class="service-card" href="{{ route('adoption-dogs.index') }}">
            <span class="service-icon" aria-hidden="true">🐶</span>
            <h3>Adopciones</h3>
            <p>Conoce perros disponibles y encuentra información para dar el siguiente paso.</p>
            <span class="text-link">Ver perros <span aria-hidden="true">→</span></span>
        </a>
        <a class="service-card" href="{{ route('events.index') }}">
            <span class="service-icon" aria-hidden="true">🎈</span>
            <h3>Eventos</h3>
            <p>Descubre actividades, encuentros y propuestas para disfrutar con tu perro.</p>
            <span class="text-link">Ver eventos <span aria-hidden="true">→</span></span>
        </a>
        <a class="service-card" href="{{ route('parks.index') }}">
            <span class="service-icon" aria-hidden="true">🌿</span>
            <h3>Parques</h3>
            <p>Explora espacios caninos compartidos por usuarios de la comunidad.</p>
            <span class="text-link">Buscar parques <span aria-hidden="true">→</span></span>
        </a>
        <a class="service-card" href="{{ route('veterinary-centers.index') }}">
            <span class="service-icon" aria-hidden="true">🩺</span>
            <h3>Centros veterinarios</h3>
            <p>Consulta centros, servicios y datos de contacto disponibles.</p>
            <span class="text-link">Ver centros <span aria-hidden="true">→</span></span>
        </a>
    </div>
</section>

<section class="section-block home-map-cta">
    <div>
        <span class="eyebrow">Cerca de ti</span>
        <h2>Encuentra espacios y servicios en el mapa</h2>
        <p class="page-lead">Consulta ubicaciones registradas de parques y centros veterinarios en una sola vista.</p>
    </div>
    <a class="btn btn-outline" href="{{ route('map.index') }}">Abrir el mapa</a>
</section>

<section class="section-block home-join">
    <div>
        <span class="eyebrow">Forma parte de la comunidad</span>
        <h2>Comparte experiencias y encuentra apoyo para cuidar.</h2>
    </div>
    @auth
        <a class="btn btn-outline" href="{{ route('dashboard') }}">Gestionar mis perros</a>
    @else
        <a class="btn btn-outline" href="{{ route('register') }}">Crear cuenta gratuita</a>
    @endauth
</section>
@endsection

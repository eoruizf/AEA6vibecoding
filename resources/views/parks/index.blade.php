@extends('layouts.app')
@section('title', 'Parques para perros')
@section('content')
<section class="page-heading">
    <div>
        <span class="eyebrow">Espacios para compartir</span>
        <h1>Parques para perros</h1>
        <p>Encuentra espacios al aire libre, consulta sus servicios y comparte tu valoración con la comunidad.</p>
    </div>
    @can('create', \App\Models\Park::class)
        <a class="btn btn-primary-action" href="{{ route('admin.parks.create') }}"><i class="bi bi-geo-alt-fill" aria-hidden="true"></i> Añadir parque</a>
    @endcan
</section>

<form method="GET" class="filter-form" role="search" aria-label="Buscar parques">
    <label>Nombre del parque
        <input name="search" placeholder="Ej. Parque del Retiro" value="{{ request('search') }}">
    </label>
    <label>Ciudad
        <input name="city" placeholder="Cualquier ciudad" value="{{ request('city') }}">
    </label>
    <label>Zona canina
        <select name="dog_zone">
            <option value="">Todas</option>
            <option value="yes" @selected(request('dog_zone') === 'yes')>Con zona canina</option>
            <option value="no" @selected(request('dog_zone') === 'no')>Sin zona canina</option>
        </select>
    </label>
    <div class="filter-actions">
        <button class="btn" type="submit">Buscar parques</button>
        <a class="btn btn-gray" href="{{ route('parks.index') }}">Limpiar</a>
    </div>
</form>

@if($parks->isEmpty())
    <div class="empty-state">
        <span class="empty-state-icon" aria-hidden="true">🌳</span>
        <h2>No hay parques con esos filtros</h2>
        <p>Prueba con otra ciudad o cambia los filtros para encontrar espacios cercanos.</p>
        <a class="btn btn-outline" href="{{ route('parks.index') }}">Ver todos los parques</a>
    </div>
@else
    <div class="grid">
        @foreach($parks as $park)
            <article class="item">
                <a href="{{ route('parks.show', $park) }}" aria-label="Ver {{ $park->name }}">
                    @if($park->image_url)
                        <img class="cover" src="{{ $park->image_url }}" alt="Parque {{ $park->name }}" loading="lazy">
                    @else
                        <div class="cover" role="img" aria-label="Imagen no disponible para {{ $park->name }}">🌳</div>
                    @endif
                </a>
                <div class="body">
                    <div class="title-with-interactions">
                        <h2><a href="{{ route('parks.show', $park) }}">{{ $park->name }}</a></h2>
                        <x-interactions :model="$park" />
                    </div>
                    <p class="muted">{{ collect([$park->address, $park->city])->filter()->implode(', ') }}</p>
                    <div class="tag-list">
                        @if($park->has_dog_zone)
                            <span class="badge badge-ok">Zona canina</span>
                        @else
                            <span class="badge badge-off">Sin zona canina</span>
                        @endif
                        @foreach(array_slice($park->services ?? [], 0, 2) as $service)
                            <span class="badge">{{ $service }}</span>
                        @endforeach
                    </div>
                    <x-rating-summary :average="$park->ratings_avg_score" :count="$park->ratings_count" />
                </div>
            </article>
        @endforeach
    </div>
    {{ $parks->links() }}
@endif
@endsection

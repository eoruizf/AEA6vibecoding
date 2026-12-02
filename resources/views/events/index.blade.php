@extends('layouts.app')
@section('title', 'Eventos')
@section('content')
<section class="page-heading">
    <div>
        <span class="eyebrow">Agenda PawCare</span>
        <h1>Eventos para compartir</h1>
        <p>Encuentros y actividades comunitarias para disfrutar y aprender junto a tu perro.</p>
    </div>
    @auth
        <a class="btn btn-primary-action" href="{{ route('events.create') }}"><i class="bi bi-calendar-plus" aria-hidden="true"></i> Crear evento</a>
    @endauth
</section>

<nav class="filter-actions" aria-label="Filtrar eventos por fecha">
    <a class="btn {{ $when === 'upcoming' ? '' : 'btn-outline' }}" href="{{ route('events.index', ['when' => 'upcoming']) }}" @if($when === 'upcoming') aria-current="page" @endif>Próximos</a>
    <a class="btn {{ $when === 'past' ? '' : 'btn-outline' }}" href="{{ route('events.index', ['when' => 'past']) }}" @if($when === 'past') aria-current="page" @endif>Pasados</a>
</nav>

<form method="GET" class="filter-form" role="search" aria-label="Buscar eventos">
    <input type="hidden" name="when" value="{{ $when }}">
    <label>Evento o lugar
        <input name="search" placeholder="Nombre o espacio" value="{{ request('search') }}">
    </label>
    <label>Ciudad
        <input name="city" placeholder="Cualquier ciudad" value="{{ request('city') }}">
    </label>
    <div class="filter-actions">
        <button class="btn" type="submit">Buscar eventos</button>
        <a class="btn btn-gray" href="{{ route('events.index', ['when' => $when]) }}">Limpiar</a>
    </div>
</form>

@if($events->isEmpty())
    <div class="empty-state">
        <span class="empty-state-icon" aria-hidden="true">🎈</span>
        <h2>{{ $when === 'upcoming' ? 'No hay próximos eventos con estos filtros' : 'No hay eventos pasados con estos filtros' }}</h2>
        <p>{{ $when === 'upcoming' ? 'Prueba con otra búsqueda o vuelve más adelante para descubrir nuevas actividades.' : 'Prueba otra búsqueda o consulta los próximos eventos.' }}</p>
        @if($when === 'upcoming')
            <a class="btn btn-outline" href="{{ route('events.index', ['when' => 'past']) }}">Ver eventos pasados</a>
        @else
            <a class="btn btn-outline" href="{{ route('events.index', ['when' => 'upcoming']) }}">Ver próximos eventos</a>
        @endif
    </div>
@else
    <div class="grid">
        @foreach($events as $event)
            <article class="item">
                <a href="{{ route('events.show', $event) }}" aria-label="Ver el evento {{ $event->title }}">
                    @if($event->image_url)
                        <img class="cover" src="{{ $event->image_url }}" alt="Imagen de {{ $event->title }}" loading="lazy">
                    @else
                        <div class="cover" role="img" aria-label="Imagen no disponible para {{ $event->title }}">🎈</div>
                    @endif
                </a>
                <div class="body">
                    <div class="title-with-interactions">
                        <h2><a href="{{ route('events.show', $event) }}">{{ $event->title }}</a></h2>
                        <x-interactions :model="$event" />
                    </div>
                    <div class="row row-between">
                        @if($event->is_cancelled)
                            <span class="badge badge-red">Cancelado</span>
                        @elseif($when === 'past')
                            <span class="badge badge-off">Finalizado</span>
                        @else
                            <span class="badge badge-ok">Próximo</span>
                        @endif
                    </div>
                    <p class="muted">{{ $event->starts_at->translatedFormat('D, d M Y · H:i') }}</p>
                    <p>{{ collect([$event->location_name, $event->city])->filter()->implode(' · ') ?: 'Lugar por confirmar' }}</p>
                    <p class="muted">{{ $event->is_free ? 'Gratuito' : number_format((float) $event->price, 2, ',', '.').' €' }}</p>
                    <x-rating-summary :average="$event->ratings_avg_score" :count="$event->ratings_count" />
                </div>
            </article>
        @endforeach
    </div>
    {{ $events->links() }}
@endif
@endsection

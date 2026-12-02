@extends('layouts.app')
@section('title', $event->title)
@section('content')
@php($eventHasEnded = ($event->ends_at ?? $event->starts_at)->isPast())
<nav class="breadcrumb" aria-label="Ruta de navegación">
    <a href="{{ route('events.index') }}">Eventos</a>
    <span aria-hidden="true">/</span>
    <span aria-current="page">{{ $event->title }}</span>
</nav>
<div class="card">
    <div class="page-heading">
        <div>
            <span class="eyebrow">Evento comunitario</span>
            <div class="title-with-interactions">
                <h1>{{ $event->title }}</h1>
                <x-interactions :model="$event" />
            </div>
            @if($event->is_cancelled)
                <span class="badge badge-red">Cancelado</span>
            @elseif($eventHasEnded)
                <span class="badge badge-off">Finalizado</span>
            @elseif($event->starts_at->isPast())
                <span class="badge badge-warn">En curso</span>
            @else
                <span class="badge badge-ok">Próximo</span>
            @endif
            <div class="detail-rating-summary">
                <x-rating-summary :average="$ratingDetails['averageRating']" :count="$ratingDetails['ratingCount']" />
                <span class="badge">Community Review</span>
            </div>
        </div>
        @can('update', $event)
            <div class="table-actions">
                <a class="btn btn-gray" href="{{ route('events.edit', $event) }}">Editar evento</a>
                <form method="POST" action="{{ route('events.destroy', $event) }}" onsubmit="return confirm('¿Eliminar este evento?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger">Eliminar</button>
                </form>
            </div>
        @endcan
    </div>

    @if($event->image_url)
        <img class="detail-cover" src="{{ $event->image_url }}" alt="Imagen de {{ $event->title }}" loading="lazy">
    @else
        <div class="media-placeholder detail-cover-placeholder" role="img" aria-label="Imagen no disponible para {{ $event->title }}">🎈</div>
    @endif

    <p class="page-lead">{{ $event->description ?: 'El organizador todavía no ha añadido una descripción.' }}</p>

    <table class="detail-table">
        <tbody>
            <tr><th scope="row">Fecha</th><td>{{ $event->starts_at->translatedFormat('l d F Y, H:i') }}
                @if($event->ends_at) – {{ $event->ends_at->format('H:i') }} @endif</td></tr>
            <tr><th scope="row">Lugar</th><td>{{ $event->location_name ?? 'No especificado' }}</td></tr>
            <tr><th scope="row">Dirección</th><td>{{ collect([$event->address, $event->city])->filter()->implode(', ') ?: 'No especificada' }}</td></tr>
            <tr><th scope="row">Precio</th><td>{{ $event->is_free ? 'Gratis' : number_format($event->price, 2, ',', '.').' €' }}</td></tr>
            <tr><th scope="row">Aforo orientativo</th><td>{{ $event->max_attendees ?? 'No especificado' }} <span class="field-help">No implica reserva de plaza.</span></td></tr>
            <tr><th scope="row">Organiza</th><td><a href="{{ route('users.show', $event->user) }}">{{ $event->user->name }}</a></td></tr>
        </tbody>
    </table>

    <x-comments :model="$event" />
    <x-ratings :model="$event" :details="$ratingDetails" />
</div>
@endsection
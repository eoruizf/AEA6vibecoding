@extends('layouts.app')
@section('title', $park->name)
@section('content')
<nav class="breadcrumb" aria-label="Ruta de navegación">
    <a href="{{ route('parks.index') }}">Parques</a>
    <span aria-hidden="true">/</span>
    <span aria-current="page">{{ $park->name }}</span>
</nav>
<article class="card">
    <div class="page-heading">
        <div>
            <span class="eyebrow">Espacio para perros</span>
            <div class="title-with-interactions">
                <h1>{{ $park->name }}</h1>
                <x-interactions :model="$park" />
            </div>
            <x-rating-summary :average="$ratingDetails['averageRating']" :count="$ratingDetails['ratingCount']" />
        </div>
        @can('update', $park)
            <div class="table-actions">
                <a class="btn btn-gray" href="{{ route('admin.parks.edit', $park) }}">Editar parque</a>
                <form method="POST" action="{{ route('admin.parks.destroy', $park) }}" onsubmit="return confirm('¿Eliminar este parque?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger" type="submit">Eliminar</button>
                </form>
            </div>
        @endcan
    </div>

    @if($park->image_url)
        <img class="detail-cover" src="{{ $park->image_url }}" alt="Parque {{ $park->name }}" loading="lazy">
    @else
        <div class="media-placeholder detail-cover-placeholder" role="img" aria-label="Imagen no disponible para {{ $park->name }}">🌳</div>
    @endif
    <p class="page-lead">{{ $park->description ?: 'Aún no hay una descripción disponible para este parque.' }}</p>

    <div class="tag-list detail-tags">
        @if($park->has_dog_zone)
            <span class="badge badge-ok">Zona canina</span>
        @else
            <span class="badge badge-off">Sin zona canina</span>
        @endif
        @foreach($park->services ?? [] as $service)
            <span class="badge">{{ $service }}</span>
        @endforeach
    </div>

    <table class="detail-table">
        <tbody>
            <tr><th scope="row">Dirección</th><td>{{ $park->address }}, {{ $park->city }}</td></tr>
            <tr><th scope="row">Horarios</th><td>{{ $park->opening_hours ?: 'Sin información disponible' }}</td></tr>
            <tr><th scope="row">Teléfono</th><td>@if($park->phone)<a href="tel:{{ $park->phone }}">{{ $park->phone }}</a>@else No disponible @endif</td></tr>
            <tr><th scope="row">Email</th><td>@if($park->email)<a href="mailto:{{ $park->email }}">{{ $park->email }}</a>@else No disponible @endif</td></tr>
            <tr><th scope="row">Sitio web</th><td>@if($park->website)<a href="{{ $park->website }}" target="_blank" rel="noopener noreferrer">Visitar sitio web<span class="sr-only"> (se abre en una pestaña nueva)</span></a>@else No disponible @endif</td></tr>
            <tr><th scope="row">Ubicación</th><td>
                @if($park->latitude !== null && $park->longitude !== null)
                    <a href="https://www.google.com/maps/search/?api=1&amp;query={{ $park->latitude }},{{ $park->longitude }}" target="_blank" rel="noopener noreferrer">Ver en el mapa<span class="sr-only"> (se abre en una pestaña nueva)</span></a>
                @else
                    Coordenadas pendientes
                @endif
            </td></tr>
        </tbody>
    </table>

    <x-comments :model="$park" />
    <x-ratings :model="$park" :details="$ratingDetails" />
</article>
@endsection

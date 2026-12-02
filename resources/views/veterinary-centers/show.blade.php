@extends('layouts.app')
@section('title', $veterinaryCenter->name)
@section('content')
<nav class="breadcrumb" aria-label="Ruta de navegación">
    <a href="{{ route('veterinary-centers.index') }}">Centros veterinarios</a>
    <span aria-hidden="true">/</span>
    <span aria-current="page">{{ $veterinaryCenter->name }}</span>
</nav>
<article class="card">
    <div class="page-heading">
        <div>
            <span class="eyebrow">Centro veterinario</span>
            <div class="title-with-interactions">
                <h1>{{ $veterinaryCenter->name }}</h1>
                <x-interactions :model="$veterinaryCenter" />
            </div>
            <x-rating-summary :average="$ratingDetails['averageRating']" :count="$ratingDetails['ratingCount']" />
        </div>
        @can('update', $veterinaryCenter)
            <div class="table-actions">
                <a class="btn btn-gray" href="{{ route('admin.veterinary-centers.edit', $veterinaryCenter) }}">Editar centro</a>
                <form method="POST" action="{{ route('admin.veterinary-centers.destroy', $veterinaryCenter) }}" onsubmit="return confirm('¿Eliminar este centro veterinario?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger" type="submit">Eliminar</button>
                </form>
            </div>
        @endcan
    </div>

    @if($veterinaryCenter->image_url)
        <img class="detail-cover" src="{{ $veterinaryCenter->image_url }}" alt="Centro veterinario {{ $veterinaryCenter->name }}" loading="lazy">
    @else
        <div class="media-placeholder detail-cover-placeholder" role="img" aria-label="Imagen no disponible para {{ $veterinaryCenter->name }}">🩺</div>
    @endif
    <p class="page-lead">{{ $veterinaryCenter->description ?: 'Aún no hay una descripción disponible para este centro.' }}</p>

    <div class="tag-list detail-tags">
        @foreach($veterinaryCenter->services ?? [] as $service)
            <span class="badge">{{ $service }}</span>
        @endforeach
        @if(empty($veterinaryCenter->services))
            <span class="muted">Servicios por confirmar</span>
        @endif
    </div>

    <table class="detail-table">
        <tbody>
            <tr><th scope="row">Dirección</th><td>{{ $veterinaryCenter->address }}, {{ $veterinaryCenter->city }}</td></tr>
            <tr><th scope="row">Horarios</th><td>{{ $veterinaryCenter->opening_hours ?: 'Sin información disponible' }}</td></tr>
            <tr><th scope="row">Teléfono</th><td>@if($veterinaryCenter->phone)<a href="tel:{{ $veterinaryCenter->phone }}">{{ $veterinaryCenter->phone }}</a>@else No disponible @endif</td></tr>
            <tr><th scope="row">Email</th><td>@if($veterinaryCenter->email)<a href="mailto:{{ $veterinaryCenter->email }}">{{ $veterinaryCenter->email }}</a>@else No disponible @endif</td></tr>
            <tr><th scope="row">Sitio web</th><td>@if($veterinaryCenter->website)<a href="{{ $veterinaryCenter->website }}" target="_blank" rel="noopener noreferrer">Visitar sitio web<span class="sr-only"> (se abre en una pestaña nueva)</span></a>@else No disponible @endif</td></tr>
            <tr><th scope="row">Ubicación</th><td>
                @if($veterinaryCenter->latitude !== null && $veterinaryCenter->longitude !== null)
                    <a href="https://www.google.com/maps/search/?api=1&amp;query={{ $veterinaryCenter->latitude }},{{ $veterinaryCenter->longitude }}" target="_blank" rel="noopener noreferrer">Ver en el mapa<span class="sr-only"> (se abre en una pestaña nueva)</span></a>
                @else
                    Coordenadas pendientes
                @endif
            </td></tr>
        </tbody>
    </table>

    <x-comments :model="$veterinaryCenter" />
    <x-ratings :model="$veterinaryCenter" :details="$ratingDetails" />
</article>
@endsection

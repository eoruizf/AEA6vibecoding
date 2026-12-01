@extends('layouts.app')

@section('title', 'Mapa de servicios para tu mascota')

@section('content')
<div class="paw-map-page">
    <div class="paw-map-heading">
        <div>
            <h1>Mapa de servicios para tu mascota</h1>
            <p>Consulta parques para perros y centros veterinarios registrados en PawCare.</p>
        </div>
        <div class="paw-map-legend" aria-label="Leyenda del mapa">
            <span><b class="legend-icon park" aria-hidden="true">🐕</b> Parques</span>
            <span><b class="legend-icon veterinary" aria-hidden="true">🏥</b> Centros veterinarios</span>
        </div>
    </div>

    <div class="paw-map-toolbar" role="group" aria-label="Filtrar lugares del mapa">
        <button type="button" class="map-filter active" data-filter="all" aria-pressed="true">Todos</button>
        <button type="button" class="map-filter" data-filter="park" aria-pressed="false">Parques</button>
        <button type="button" class="map-filter" data-filter="veterinary" aria-pressed="false">Centros veterinarios</button>
    </div>

    <div id="pawcare-map" aria-label="Mapa interactivo de parques y centros veterinarios"></div>

    @if($missingLocations->isNotEmpty())
        <div class="missing-location-notice">
            <strong>Ubicación pendiente:</strong>
            {{ $missingLocations->map(fn ($place) => $place['name'])->implode(', ') }} todavía no tienen coordenadas registradas.
        </div>
    @endif
</div>

<script id="pawcare-map-data" type="application/json">{!! json_encode([
    'parks' => $parksData,
    'veterinaryCenters' => $veterinaryCentersData,
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!}</script>

@endsection

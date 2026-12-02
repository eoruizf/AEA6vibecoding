@extends('layouts.app')
@section('title', 'Centros veterinarios')
@section('content')
<section class="page-heading">
    <div>
        <span class="eyebrow">Atención y bienestar</span>
        <h1>Centros veterinarios</h1>
        <p>Explora centros de atención para tu mascota, sus servicios y opiniones de la comunidad.</p>
    </div>
    @can('create', \App\Models\VeterinaryCenter::class)
        <a class="btn btn-primary-action" href="{{ route('admin.veterinary-centers.create') }}"><i class="bi bi-hospital" aria-hidden="true"></i> Añadir centro veterinario</a>
    @endcan
</section>

<form method="GET" class="filter-form" role="search" aria-label="Buscar centros veterinarios">
    <label>Nombre del centro
        <input name="search" placeholder="Ej. Clínica veterinaria" value="{{ request('search') }}">
    </label>
    <label>Ciudad
        <input name="city" placeholder="Cualquier ciudad" value="{{ request('city') }}">
    </label>
    <label>Servicio
        <select name="service">
            <option value="">Todos los servicios</option>
            @foreach(\App\Http\Controllers\VeterinaryCenterController::SERVICES as $service)
                <option value="{{ $service }}" @selected(request('service') === $service)>{{ $service }}</option>
            @endforeach
        </select>
    </label>
    <div class="filter-actions">
        <button class="btn" type="submit">Buscar centros</button>
        <a class="btn btn-gray" href="{{ route('veterinary-centers.index') }}">Limpiar</a>
    </div>
</form>

@if($centers->isEmpty())
    <div class="empty-state">
        <span class="empty-state-icon" aria-hidden="true">🩺</span>
        <h2>No hay centros con esos filtros</h2>
        <p>Prueba con otro servicio o ciudad para consultar otros centros veterinarios.</p>
        <a class="btn btn-outline" href="{{ route('veterinary-centers.index') }}">Ver todos los centros</a>
    </div>
@else
    <div class="grid">
        @foreach($centers as $center)
            <article class="item">
                <a href="{{ route('veterinary-centers.show', $center) }}" aria-label="Ver {{ $center->name }}">
                    @if($center->image_url)
                        <img class="cover" src="{{ $center->image_url }}" alt="Centro veterinario {{ $center->name }}" loading="lazy">
                    @else
                        <div class="cover" role="img" aria-label="Imagen no disponible para {{ $center->name }}">🩺</div>
                    @endif
                </a>
                <div class="body">
                    <div class="title-with-interactions">
                        <h2><a href="{{ route('veterinary-centers.show', $center) }}">{{ $center->name }}</a></h2>
                        <x-interactions :model="$center" />
                    </div>
                    <p class="muted">{{ collect([$center->address, $center->city])->filter()->implode(', ') }}</p>
                    <div class="tag-list">
                        @foreach(array_slice($center->services ?? [], 0, 3) as $service)
                            <span class="badge">{{ $service }}</span>
                        @endforeach
                        @if(count($center->services ?? []) > 3)
                            <span class="badge badge-off">+{{ count($center->services) - 3 }}</span>
                        @endif
                    </div>
                    <x-rating-summary :average="$center->ratings_avg_score" :count="$center->ratings_count" />
                </div>
            </article>
        @endforeach
    </div>
    {{ $centers->links() }}
@endif
@endsection

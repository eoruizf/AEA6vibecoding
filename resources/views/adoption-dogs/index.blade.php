@extends('layouts.app')
@section('title', 'Adopciones')
@section('content')
<section class="page-heading">
    <div>
        <span class="eyebrow">Adopción responsable</span>
        <h1>Perros que buscan familia</h1>
        <p>Conoce cada historia y contacta con la persona responsable cuando estés preparado para dar el siguiente paso.</p>
    </div>
    @auth
        <a class="btn btn-primary-action" href="{{ route('adoption-dogs.create') }}"><i class="bi bi-heart-fill" aria-hidden="true"></i> Publicar un perro</a>
    @endauth
</section>

<form method="GET" class="filter-form" role="search" aria-label="Buscar perros en adopción">
    <label>Nombre o raza
        <input name="search" placeholder="Ej. Nube o mestizo" value="{{ request('search') }}">
    </label>
    <label>Ciudad
        <input name="city" placeholder="Cualquier ciudad" value="{{ request('city') }}">
    </label>
    <label>Sexo
        <select name="sex">
            <option value="">Cualquiera</option>
            @foreach(\App\Models\AdoptionDog::SEXES as $key => $label)
                <option value="{{ $key }}" @selected(request('sex') === $key)>{{ $label }}</option>
            @endforeach
        </select>
    </label>
    <label>Tamaño
        <select name="size">
            <option value="">Cualquiera</option>
            @foreach(\App\Models\AdoptionDog::SIZES as $key => $label)
                <option value="{{ $key }}" @selected(request('size') === $key)>{{ $label }}</option>
            @endforeach
        </select>
    </label>
    <label>Estado
        <select name="status">
            <option value="all" @selected($status === 'all')>Todos</option>
            @foreach(\App\Models\AdoptionDog::STATUSES as $key => $label)
                <option value="{{ $key }}" @selected($status === $key)>{{ $label }}</option>
            @endforeach
        </select>
    </label>
    <div class="filter-actions">
        <button class="btn" type="submit">Aplicar filtros</button>
        <a class="btn btn-gray" href="{{ route('adoption-dogs.index') }}">Limpiar</a>
    </div>
</form>

@if($dogs->isEmpty())
    <div class="empty-state">
        <span class="empty-state-icon" aria-hidden="true">🐶</span>
        <h2>No encontramos perros con esos filtros</h2>
        <p>Prueba con otra ciudad, tamaño o estado para ver más anuncios.</p>
        <a class="btn btn-outline" href="{{ route('adoption-dogs.index') }}">Ver todos los anuncios</a>
    </div>
@else
    <div class="grid">
        @foreach($dogs as $dog)
            <article class="item">
                <a href="{{ route('adoption-dogs.show', $dog) }}" aria-label="Ver el anuncio de {{ $dog->name }}">
                    @if($dog->photo_urls)
                        <img class="cover" src="{{ $dog->photo_urls[0] }}" alt="Fotografía de {{ $dog->name }}" loading="lazy">
                    @else
                        <div class="cover" role="img" aria-label="No hay fotografía de {{ $dog->name }}">🐶</div>
                    @endif
                </a>
                <div class="body">
                    <div class="title-with-interactions">
                        <h2><a href="{{ route('adoption-dogs.show', $dog) }}">{{ $dog->name }}</a></h2>
                        <x-interactions :model="$dog" />
                    </div>
                    <div class="row row-between">
                        <span class="badge {{ $dog->status_class }}">{{ $dog->status_label }}</span>
                    </div>
                    <p class="muted">{{ $dog->breed ?? 'Raza no especificada' }} · {{ $dog->sex_label }} · {{ $dog->age ?? 'Edad no indicada' }}</p>
                    <p class="muted">{{ $dog->size_label ?? 'Tamaño no indicado' }} · {{ $dog->city ?? 'Ubicación no indicada' }}</p>
                </div>
            </article>
        @endforeach
    </div>
    {{ $dogs->links() }}
@endif
@endsection

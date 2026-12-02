@extends('layouts.app')
@section('title', $dog->name)
@section('content')
<nav class="breadcrumb" aria-label="Ruta de navegación">
    <a href="{{ route('dogs.index') }}">Mis perros</a>
    <span aria-hidden="true">/</span>
    <span aria-current="page">{{ $dog->name }}</span>
</nav>
<article class="card">
    <div class="page-heading">
        <div>
            <span class="eyebrow">Mi perfil</span>
            <div class="title-with-interactions">
                <h1>{{ $dog->name }}</h1>
                <x-interactions :model="$dog" />
            </div>
        </div>
        <a class="btn btn-gray" href="{{ route('dogs.edit', $dog) }}">Editar información</a>
    </div>

    <div class="gallery">
        @forelse($dog->photo_urls as $index => $url)
            <img src="{{ $url }}" alt="Foto {{ $index + 1 }} de {{ $dog->name }}" loading="lazy">
        @empty
            <div class="media-placeholder" role="img" aria-label="No hay fotografías disponibles de {{ $dog->name }}">🐕</div>
        @endforelse
    </div>

    <p class="page-lead">{{ $dog->description ?: 'Aún no has añadido una descripción.' }}</p>
    <table class="detail-table">
        <tbody>
            <tr><th scope="row">Raza</th><td>{{ $dog->breed ?: 'Sin especificar' }}</td></tr>
            <tr><th scope="row">Sexo</th><td>{{ $dog->sex_label }}</td></tr>
            <tr><th scope="row">Edad</th><td>{{ $dog->age ?? 'Sin especificar' }}</td></tr>
            <tr><th scope="row">Peso</th><td>{{ $dog->weight ? $dog->weight.' kg' : 'Sin especificar' }}</td></tr>
            <tr><th scope="row">Color</th><td>{{ $dog->color ?: 'Sin especificar' }}</td></tr>
            <tr><th scope="row">Esterilizado/a</th><td>{{ $dog->is_neutered ? 'Sí' : 'No' }}</td></tr>
            <tr><th scope="row">Microchip</th><td>{{ $dog->microchip_number ?: 'Sin especificar' }}</td></tr>
            <tr><th scope="row">Responsable</th><td>{{ $dog->user->name }}</td></tr>
        </tbody>
    </table>

    <x-comments :model="$dog" />
</article>
@endsection

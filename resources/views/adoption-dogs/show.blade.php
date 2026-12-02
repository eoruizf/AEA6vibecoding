@extends('layouts.app')
@section('title', $dog->name)
@section('content')
<nav class="breadcrumb" aria-label="Ruta de navegación">
    <a href="{{ route('adoption-dogs.index') }}">Adopciones</a>
    <span aria-hidden="true">/</span>
    <span aria-current="page">{{ $dog->name }}</span>
</nav>
<div class="card">
    <div class="page-heading">
        <div>
            <span class="eyebrow">Anuncio de adopción</span>
            <div class="title-with-interactions">
                <h1>{{ $dog->name }}</h1>
                <x-interactions :model="$dog" />
            </div>
            <span class="badge {{ $dog->status_class }}">{{ $dog->status_label }}</span>
        </div>
        @can('update', $dog)
            <div class="table-actions">
                <a class="btn btn-gray" href="{{ route('adoption-dogs.edit', $dog) }}">Editar anuncio</a>
                <form method="POST" action="{{ route('adoption-dogs.destroy', $dog) }}" onsubmit="return confirm('¿Eliminar este anuncio?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger" type="submit">Eliminar</button>
                </form>
            </div>
        @endcan
    </div>

    <div class="gallery">
        @forelse($dog->photo_urls as $url)
            <img src="{{ $url }}" alt="Fotografía de {{ $dog->name }}" loading="lazy">
        @empty
            <div class="media-placeholder" role="img" aria-label="No hay fotografías disponibles de {{ $dog->name }}">🐶</div>
        @endforelse
    </div>

    <p class="page-lead">{{ $dog->description ?: 'La persona responsable todavía no ha añadido una descripción.' }}</p>

    <table class="detail-table">
        <tbody>
        <tr><th scope="row">Raza</th><td>{{ $dog->breed ?: 'Sin especificar' }}</td></tr>
        <tr><th scope="row">Sexo</th><td>{{ $dog->sex_label }}</td></tr>
        <tr><th scope="row">Tamaño</th><td>{{ $dog->size_label ?: 'Sin especificar' }}</td></tr>
        <tr><th scope="row">Edad</th><td>{{ $dog->age ?? 'Sin especificar' }}</td></tr>
        <tr><th scope="row">Peso</th><td>{{ $dog->weight ? $dog->weight.' kg' : 'Sin especificar' }}</td></tr>
        <tr><th scope="row">Color</th><td>{{ $dog->color ?: 'Sin especificar' }}</td></tr>
        <tr><th scope="row">Ciudad</th><td>{{ $dog->city ?: 'Sin especificar' }}</td></tr>
        <tr><th scope="row">Esterilizado/a</th><td>{{ $dog->is_neutered ? 'Sí' : 'No' }}</td></tr>
        <tr><th scope="row">Vacunado/a</th><td>{{ $dog->is_vaccinated ? 'Sí' : 'No' }}</td></tr>
        <tr><th scope="row">Microchip</th><td>{{ $dog->is_microchipped ? 'Sí' : 'No' }}</td></tr>
        <tr><th scope="row">Bueno con niños</th><td>{{ $dog->good_with_kids ? 'Sí' : 'No' }}</td></tr>
        <tr><th scope="row">Bueno con otros perros</th><td>{{ $dog->good_with_dogs ? 'Sí' : 'No' }}</td></tr>
        <tr><th scope="row">Requisitos</th><td>{{ $dog->adoption_requirements ?: 'Sin requisitos indicados' }}</td></tr>
        <tr>
            <th scope="row">Contacto</th>
            <td>
                <a href="{{ route('users.show', $dog->user) }}">{{ $dog->user->name }}</a>
                @if($dog->user->contact_phone) · <a href="tel:{{ $dog->user->contact_phone }}">{{ $dog->user->contact_phone }}</a> @endif
                @if($dog->user->contact_email ?? $dog->user->email) · <a href="mailto:{{ $dog->user->contact_email ?? $dog->user->email }}">{{ $dog->user->contact_email ?? $dog->user->email }}</a> @endif
            </td>
        </tr>
        </tbody>
    </table>

    @auth
        @if(auth()->id() !== $dog->user_id)
            @if($sentRequest)
            <div class="alert alert-success" role="status">
                Ya has enviado una solicitud. Estado: <strong>{{ $sentRequest->status_label }}</strong>.
                @if($sentRequest->status === \App\Models\AdoptionRequest::STATUS_ACCEPTED)
                    La adopción se completará cuando ambas partes confirmen la entrega.
                @endif
                </div>
            @elseif($dog->status === 'available')
                <div class="card adoption-request-card">
                    <h3>Solicitar adopción</h3>
                    <form method="POST" action="{{ route('adoption-requests.store', $dog) }}">
                        @csrf
                        <label for="adoption-message">Mensaje opcional para el responsable</label>
                        <textarea id="adoption-message" name="message" maxlength="2000" placeholder="Cuéntale por qué puedes cuidar de {{ $dog->name }}...">{{ old('message') }}</textarea>
                        <button class="btn btn-primary-action" type="submit"><i class="bi bi-send" aria-hidden="true"></i> Enviar solicitud</button>
                    </form>
                </div>
            @else
                <div class="alert alert-error">Este perro no está disponible para nuevas solicitudes.</div>
            @endif
        @else
            <p class="muted">Este anuncio es tuyo.</p>
        @endif
    @else
        <div class="alert alert-warning">
            <span aria-hidden="true">ℹ</span>
            <div>Para enviar una solicitud, primero <a href="{{ route('login') }}">inicia sesión</a> o <a href="{{ route('register') }}">crea una cuenta</a>.</div>
        </div>
    @endauth

    <x-comments :model="$dog" />
</div>
@endsection
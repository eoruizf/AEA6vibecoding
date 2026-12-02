@extends('layouts.app')
@section('title', 'Mis favoritos')
@section('content')
@php($labels = [
    'event' => 'Evento',
    'adoption_dog' => 'Adopción',
    'dog' => 'Perro',
    'park' => 'Parque',
    'veterinary_center' => 'Centro veterinario',
])
<section class="page-heading">
    <div>
        <span class="eyebrow">Tu colección</span>
        <h1>Mis favoritos</h1>
        <p>Accede rápidamente a los lugares, perros y eventos que quieres volver a consultar.</p>
    </div>
</section>

<div class="empty-state" data-favorites-empty @if($favorites->isNotEmpty()) hidden @endif>
        <span class="empty-state-icon" aria-hidden="true">☆</span>
        <h2>Aún no has guardado favoritos</h2>
        <p>Usa el botón «Guardar» en un perro, parque, centro veterinario o evento para tenerlo a mano.</p>
        <div class="hero-actions">
            <a class="btn btn-primary-action" href="{{ route('adoption-dogs.index') }}"><i class="bi bi-heart-fill" aria-hidden="true"></i> Explorar adopciones</a>
            <a class="btn btn-outline" href="{{ route('parks.index') }}">Descubrir parques</a>
        </div>
    </div>
    <div class="table-scroll" data-favorites-table @if($favorites->isEmpty()) hidden @endif tabindex="0" role="region" aria-label="Lista de favoritos, desplazable horizontalmente">
        <table>
            <thead><tr><th scope="col">Tipo</th><th scope="col">Título</th><th scope="col"><span class="sr-only">Acciones</span></th></tr></thead>
            <tbody data-favorites-list>
            @foreach($favorites as $favorite)
                @if($favorite->favoritable)
                    <tr data-favorite-row>
                        <td><span class="badge">{{ $labels[$favorite->favoritable_type] ?? $favorite->favoritable_type }}</span></td>
                        <td><a href="{{ $favorite->favoritable->show_url }}">{{ $favorite->favoritable->display_title }}</a></td>
                        <td>
                            <form method="POST" action="{{ route('favorites.toggle', [$favorite->favoritable_type, $favorite->favoritable_id]) }}" data-async-form data-async-type="interaction" data-interaction="favorite">
                                @csrf
                                <button class="btn btn-danger btn-small" type="submit" aria-label="Quitar {{ $favorite->favoritable->display_title }} de favoritos">Quitar</button>
                                <span class="async-feedback" data-async-feedback aria-live="polite"></span>
                            </form>
                        </td>
                    </tr>
                @endif
            @endforeach
            </tbody>
        </table>
    </div>
@endsection

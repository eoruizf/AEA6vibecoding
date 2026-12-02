@extends('layouts.app')
@section('title', 'Perros')
@section('content')
<section class="page-heading">
    <div>
        <span class="eyebrow">Mi PawCare</span>
        <h1>{{ auth()->user()->isAdmin() ? 'Gestión de perros' : 'Mis perros' }}</h1>
        <p>{{ auth()->user()->isAdmin() ? 'Consulta y administra los perfiles de perros registrados.' : 'Mantén reunida la información de tus perros.' }}</p>
    </div>
    <a class="btn btn-primary-action" href="{{ route('dogs.create') }}"><i class="bi bi-plus-lg" aria-hidden="true"></i> Añadir un perro</a>
</section>
<div class="card">
    @if($dogs->isEmpty())
        <div class="empty-state">
            <span class="empty-state-icon" aria-hidden="true">🐕</span>
            <h2>{{ auth()->user()->isAdmin() ? 'Aún no hay perros registrados' : 'Aún no has añadido ningún perro' }}</h2>
            <p>{{ auth()->user()->isAdmin() ? 'Los perfiles aparecerán aquí cuando se registren.' : 'Añade información y fotografías para tener su perfil a mano.' }}</p>
            <a class="btn btn-primary-action" href="{{ route('dogs.create') }}"><i class="bi bi-plus-lg" aria-hidden="true"></i> Añadir un perro</a>
        </div>
    @else
    <div class="table-scroll" role="region" aria-label="Lista de perros" tabindex="0">
    <table>
        <thead>
            <tr>
                <th></th><th>Nombre</th><th>Raza</th><th>Sexo</th><th>Edad</th>
                @if(auth()->user()->isAdmin())<th>Dueño</th>@endif
                <th></th>
            </tr>
        </thead>
        <tbody>
        @foreach($dogs as $dog)
            <tr>
                <td>
                    @if($dog->photo_urls)
                        <img src="{{ $dog->photo_urls[0] }}" alt="Fotografía de {{ $dog->name }}" width="48" height="48" loading="lazy">
                    @else
                        <span class="dog-placeholder" role="img" aria-label="Sin fotografía de {{ $dog->name }}">🐾</span>
                    @endif
                </td>
                <td><a href="{{ route('dogs.show', $dog) }}">{{ $dog->name }}</a></td>
                <td>{{ $dog->breed ?? '-' }}</td>
                <td>{{ $dog->sex_label }}</td>
                <td>{{ $dog->age ?? '-' }}</td>
                @if(auth()->user()->isAdmin())<td>{{ $dog->user->name }}</td>@endif
                <td>
                    <div class="table-actions">
                    <a class="btn btn-gray btn-small" href="{{ route('dogs.edit', $dog) }}">Editar</a>
                    <form method="POST" action="{{ route('dogs.destroy', $dog) }}" onsubmit="return confirm('¿Eliminar este perro?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-small" type="submit">Eliminar</button>
                    </form>
                    </div>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
    </div>

    {{ $dogs->links() }}
    @endif
</div>
@endsection
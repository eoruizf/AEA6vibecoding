@extends('layouts.app')
@section('title', 'Administrar usuarios')
@section('content')
<section class="page-heading">
    <div>
        <span class="eyebrow">Administración</span>
        <h1>Usuarios</h1>
        <p>Consulta las cuentas y gestiona sus datos y permisos.</p>
    </div>
    <a class="btn btn-primary-action" href="{{ route('admin.users.create') }}"><i class="bi bi-person-plus" aria-hidden="true"></i> Crear usuario</a>
</section>

<form method="GET" class="filter-form" role="search" aria-label="Buscar usuarios">
    <label>Nombre o correo
        <input name="search" placeholder="Buscar usuario" value="{{ request('search') }}">
    </label>
    <label>Rol
        <select name="role">
            <option value="">Todos los roles</option>
            @foreach(\App\Models\User::ROLES as $role)
                <option value="{{ $role }}" @selected(request('role') === $role)>{{ $role === 'admin' ? 'Administrador' : 'Usuario' }}</option>
            @endforeach
        </select>
    </label>
    <div class="filter-actions">
        <button class="btn" type="submit">Buscar usuarios</button>
        <a class="btn btn-gray" href="{{ route('admin.users.index') }}">Limpiar</a>
    </div>
</form>

@if($users->isEmpty())
    <div class="empty-state">
        <span class="empty-state-icon" aria-hidden="true">👥</span>
        <h2>No se encontraron usuarios</h2>
        <p>Prueba con otros términos o cambia el filtro de rol.</p>
    </div>
@else
    <div class="table-scroll" tabindex="0" role="region" aria-label="Tabla de usuarios, desplazable horizontalmente">
        <table>
            <thead><tr><th scope="col">#</th><th scope="col">Nombre</th><th scope="col">Correo</th><th scope="col">Rol</th><th scope="col">Teléfono</th><th scope="col"><span class="sr-only">Acciones</span></th></tr></thead>
            <tbody>
            @foreach($users as $user)
                <tr>
                    <td>{{ $user->id }}</td>
                    <td><div class="row"><x-avatar :user="$user" :size="36" /><a href="{{ route('users.show', $user) }}">{{ $user->name }}</a></div></td>
                    <td>{{ $user->email }}</td>
                    <td><span class="badge {{ $user->isAdmin() ? 'badge-admin' : '' }}">{{ $user->role_label }}</span></td>
                    <td>{{ $user->contact_phone ?: '—' }}</td>
                    <td>
                        <div class="table-actions">
                            <a class="btn btn-gray btn-small" href="{{ route('admin.users.edit', $user) }}">Editar</a>
                            @unless($user->is(auth()->user()))
                                <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('¿Eliminar este usuario?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-danger btn-small" type="submit">Eliminar</button>
                                </form>
                            @endunless
                        </div>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    {{ $users->links() }}
@endif
@endsection

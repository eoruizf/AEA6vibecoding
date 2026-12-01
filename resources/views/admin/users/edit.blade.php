@extends('layouts.app')
@section('title', 'Editar usuario')
@section('content')
<section class="card form-page form-page--narrow">
    <span class="eyebrow">Administración</span>
    <h1>Editar usuario</h1>
    <p class="page-lead">Actualiza el rol y los datos de contacto de {{ $user->name }}.</p>
    <form method="POST" action="{{ route('admin.users.update', $user) }}">
        @method('PUT')
        @include('admin.users._form')
    </form>
</section>
@endsection

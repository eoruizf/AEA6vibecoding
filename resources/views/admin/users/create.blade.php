@extends('layouts.app')
@section('title', 'Crear usuario')
@section('content')
<section class="card form-page form-page--narrow">
    <span class="eyebrow">Administración</span>
    <h1>Crear usuario</h1>
    <p class="page-lead">Crea una cuenta y asigna el rol adecuado.</p>
    <form method="POST" action="{{ route('admin.users.store') }}">
        @include('admin.users._form')
    </form>
</section>
@endsection

@extends('layouts.app')
@section('title', 'Editar perro')
@section('content')
<section class="card form-page">
    <span class="eyebrow">Mi perfil</span>
    <h1>Editar a {{ $dog->name }}</h1>
    <p class="page-lead">Actualiza los datos y las fotografías de tu perro.</p>
    <form method="POST" action="{{ route('dogs.update', $dog) }}" enctype="multipart/form-data">
        @method('PUT')
        @include('dogs._form')
    </form>
</section>
@endsection

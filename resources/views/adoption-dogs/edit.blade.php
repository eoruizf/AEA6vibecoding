@extends('layouts.app')
@section('title', 'Editar anuncio')
@section('content')
<section class="card form-page">
    <span class="eyebrow">Adopción responsable</span>
    <h1>Editar anuncio de {{ $dog->name }}</h1>
    <p class="page-lead">Mantén al día la información que necesitan las personas interesadas.</p>
    <form method="POST" action="{{ route('adoption-dogs.update', $dog) }}" enctype="multipart/form-data">
        @method('PUT')
        @include('adoption-dogs._form')
    </form>
</section>
@endsection

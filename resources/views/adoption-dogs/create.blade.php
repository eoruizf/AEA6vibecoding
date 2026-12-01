@extends('layouts.app')
@section('title', 'Publicar para adopción')
@section('content')
<section class="card form-page">
    <span class="eyebrow">Adopción responsable</span>
    <h1>Publicar un perro en adopción</h1>
    <p class="page-lead">Añade información clara y fotografías recientes para ayudar a encontrarle un hogar adecuado.</p>
    <form method="POST" action="{{ route('adoption-dogs.store') }}" enctype="multipart/form-data">
        @include('adoption-dogs._form')
    </form>
</section>
@endsection

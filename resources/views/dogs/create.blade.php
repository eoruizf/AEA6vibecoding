@extends('layouts.app')
@section('title', 'Añadir un perro')
@section('content')
<section class="card form-page">
    <span class="eyebrow">Mi perfil</span>
    <h1>Añadir un perro</h1>
    <p class="page-lead">Guarda información útil sobre tu compañero para tenerla organizada en tu perfil.</p>
    <form method="POST" action="{{ route('dogs.store') }}" enctype="multipart/form-data">
        @include('dogs._form')
    </form>
</section>
@endsection

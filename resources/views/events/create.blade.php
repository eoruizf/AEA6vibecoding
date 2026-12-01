@extends('layouts.app')
@section('title', 'Crear evento')
@section('content')
<section class="card form-page">
    <span class="eyebrow">Agenda comunitaria</span>
    <h1>Crear evento</h1>
    <p class="page-lead">Comparte una actividad para que la comunidad pueda descubrirla. Las opiniones comunitarias se habilitan cuando termina el evento, si no está cancelado.</p>
    <form method="POST" action="{{ route('events.store') }}" enctype="multipart/form-data">
        @include('events._form')
    </form>
</section>
@endsection

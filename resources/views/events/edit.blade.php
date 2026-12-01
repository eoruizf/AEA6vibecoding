@extends('layouts.app')
@section('title', 'Editar evento')
@section('content')
<section class="card form-page">
    <span class="eyebrow">Agenda comunitaria</span>
    <h1>Editar evento</h1>
    <p class="page-lead">Actualiza la información para las personas interesadas.</p>
    <form method="POST" action="{{ route('events.update', $event) }}" enctype="multipart/form-data">
        @method('PUT')
        @include('events._form')
    </form>
</section>
@endsection

@extends('layouts.app')
@section('title', 'Editar parque')
@section('content')
<section class="card form-page">
    <span class="eyebrow">Administración de lugares</span>
    <h1>Editar parque</h1>
    <p class="page-lead">Revisa la información visible para las personas usuarias.</p>
    <form method="POST" action="{{ route('admin.parks.update', $park) }}" enctype="multipart/form-data">
        @method('PUT')
        @include('parks._form')
    </form>
</section>
@endsection

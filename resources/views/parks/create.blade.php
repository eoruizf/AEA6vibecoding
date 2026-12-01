@extends('layouts.app')
@section('title', 'Añadir parque')
@section('content')
<section class="card form-page">
    <span class="eyebrow">Administración de lugares</span>
    <h1>Añadir parque</h1>
    <p class="page-lead">Completa la ubicación y los servicios para que la comunidad encuentre el espacio.</p>
    <form method="POST" action="{{ route('admin.parks.store') }}" enctype="multipart/form-data">
        @include('parks._form')
    </form>
</section>
@endsection

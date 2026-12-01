@extends('layouts.app')
@section('title', 'Añadir centro veterinario')
@section('content')
<section class="card form-page">
    <span class="eyebrow">Administración de lugares</span>
    <h1>Añadir centro veterinario</h1>
    <p class="page-lead">Registra la ubicación, el contacto y los servicios que ofrece el centro.</p>
    <form method="POST" action="{{ route('admin.veterinary-centers.store') }}" enctype="multipart/form-data">
        @include('veterinary-centers._form')
    </form>
</section>
@endsection

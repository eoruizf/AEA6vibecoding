@extends('layouts.app')
@section('title', 'Editar centro veterinario')
@section('content')
<section class="card form-page">
    <span class="eyebrow">Administración de lugares</span>
    <h1>Editar centro veterinario</h1>
    <p class="page-lead">Actualiza los datos y los servicios visibles en PawCare.</p>
    <form method="POST" action="{{ route('admin.veterinary-centers.update', $veterinaryCenter) }}" enctype="multipart/form-data">
        @method('PUT')
        @include('veterinary-centers._form')
    </form>
</section>
@endsection

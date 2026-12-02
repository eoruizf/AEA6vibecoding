@extends('layouts.app')
@section('title', 'Mis solicitudes de adopción')
@section('content')
<section class="page-heading">
    <div>
        <span class="eyebrow">Adopción responsable</span>
        <h1>Mis solicitudes</h1>
        <p>Consulta las respuestas y el estado de cada proceso de adopción.</p>
    </div>
</section>

@if($requests->isEmpty())
    <div class="empty-state">
        <span class="empty-state-icon" aria-hidden="true">💌</span>
        <h2>Aún no has enviado solicitudes</h2>
        <p>Cuando encuentres un perro que encaje contigo, podrás contactar con la persona responsable desde su anuncio.</p>
        <a class="btn" href="{{ route('adoption-dogs.index') }}">Explorar perros</a>
    </div>
@else
    <div class="grid">
        @foreach($requests as $request)
            @php($dog = $request->adoptionDog)
            <article class="item">
                @if($dog && !empty($dog->photo_urls))
                    <img class="cover" src="{{ $dog->photo_urls[0] }}" alt="Foto de {{ $dog->name }}" loading="lazy">
                @else
                    <div class="cover" role="img" aria-label="Fotografía no disponible">🐕</div>
                @endif
                <div class="body">
                    <h2>{{ $dog?->name ?? 'Anuncio no disponible' }}</h2>
                    <p class="muted">Enviada el {{ $request->created_at->format('d/m/Y') }}</p>
                    <p><span class="badge {{ $request->status_class }}">{{ $request->status_label }}</span></p>
                    @if($request->message)
                        <p><strong>Tu mensaje:</strong> {{ $request->message }}</p>
                    @endif

                    @if($request->status === \App\Models\AdoptionRequest::STATUS_ACCEPTED)
                        <div class="completion-status">
                            @if($request->applicant_confirmed_at)
                                <span class="badge badge-warn">Tu confirmación recibida</span>
                                <p class="muted">La adopción se completará cuando la otra parte confirme la entrega.</p>
                            @else
                                <p class="muted">Si la adopción ya se completó, confírmalo. La otra parte también deberá confirmar.</p>
                                <form method="POST" action="{{ route('adoption-requests.confirm-completion', $request) }}" onsubmit="return confirm('¿Confirmas que la adopción se ha completado?')">
                                    @csrf
                                    <button class="btn btn-primary-action" type="submit"><i class="bi bi-check-lg" aria-hidden="true"></i> Confirmar adopción completada</button>
                                </form>
                            @endif
                        </div>
                    @elseif($request->status === \App\Models\AdoptionRequest::STATUS_COMPLETED && $dog)
                        <a class="btn btn-outline" href="{{ route('users.show', $dog->user_id) }}">Valorar al propietario</a>
                    @endif

                    @if($dog)
                        <a class="text-link" href="{{ route('adoption-dogs.show', $dog) }}">Ver anuncio <span aria-hidden="true">→</span></a>
                    @endif
                </div>
            </article>
        @endforeach
    </div>
    {{ $requests->links() }}
@endif
@endsection

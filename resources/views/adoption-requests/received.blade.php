@extends('layouts.app')
@section('title', 'Solicitudes recibidas')
@section('content')
<section class="page-heading">
    <div>
        <span class="eyebrow">Adopción responsable</span>
        <h1>Solicitudes recibidas</h1>
        <p>Revisa cada solicitud y coordina el proceso con la persona interesada.</p>
    </div>
</section>

@if($requests->isEmpty())
    <div class="empty-state">
        <span class="empty-state-icon" aria-hidden="true">📬</span>
        <h2>No tienes solicitudes recibidas todavía</h2>
        <p>Cuando alguien se interese por uno de tus anuncios, podrás revisar su solicitud aquí.</p>
        <a class="btn btn-outline" href="{{ route('adoption-dogs.index') }}">Ver anuncios de adopción</a>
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
                    <p><strong>Solicitante:</strong> <a href="{{ route('users.show', $request->user) }}">{{ $request->user->name }}</a></p>
                    @if($request->user->contact_phone)
                        <p class="muted">Teléfono: <a href="tel:{{ $request->user->contact_phone }}">{{ $request->user->contact_phone }}</a></p>
                    @endif
                    @if($request->user->contact_email ?? $request->user->email)
                        <p class="muted">Email: <a href="mailto:{{ $request->user->contact_email ?? $request->user->email }}">{{ $request->user->contact_email ?? $request->user->email }}</a></p>
                    @endif
                    <p class="muted">Recibida el {{ $request->created_at->format('d/m/Y') }}</p>
                    <p><span class="badge {{ $request->status_class }}">{{ $request->status_label }}</span></p>
                    @if($request->message)
                        <blockquote class="request-message">{{ $request->message }}</blockquote>
                    @endif
                    @if($dog)
                        <a class="text-link" href="{{ route('adoption-dogs.show', $dog) }}">Ver anuncio <span aria-hidden="true">→</span></a>
                    @endif

                    @if($request->status === \App\Models\AdoptionRequest::STATUS_PENDING && $dog?->status === 'available')
                        <div class="request-actions">
                            <form method="POST" action="{{ route('adoption-requests.accept', $request) }}" onsubmit="return confirm('¿Aceptar esta solicitud de adopción?')">
                                @csrf
                                <button class="btn btn-primary-action" type="submit"><i class="bi bi-check-lg" aria-hidden="true"></i> Aceptar solicitud</button>
                            </form>
                            <form method="POST" action="{{ route('adoption-requests.reject', $request) }}" onsubmit="return confirm('¿Rechazar esta solicitud?')">
                                @csrf
                                <button class="btn btn-danger" type="submit">Rechazar</button>
                            </form>
                        </div>
                    @endif
                    @if($request->status === \App\Models\AdoptionRequest::STATUS_ACCEPTED)
                        <div class="completion-status">
                            @if($request->owner_confirmed_at)
                                <span class="badge badge-warn">Tu confirmación recibida</span>
                                <p class="muted">Falta la confirmación del solicitante para completar la adopción.</p>
                            @else
                                <p class="muted">Cuando se haya completado la entrega, confirma aquí. El solicitante también deberá confirmar.</p>
                                <form method="POST" action="{{ route('adoption-requests.confirm-completion', $request) }}" onsubmit="return confirm('¿Confirmas que la adopción se ha completado?')">
                                    @csrf
                                    <button class="btn btn-primary-action" type="submit"><i class="bi bi-check-lg" aria-hidden="true"></i> Confirmar adopción completada</button>
                                </form>
                            @endif
                        </div>
                    @elseif($request->status === \App\Models\AdoptionRequest::STATUS_COMPLETED)
                        <a class="btn btn-outline" href="{{ route('users.show', $request->user_id) }}">Valorar al adoptante</a>
                    @endif
                </div>
            </article>
        @endforeach
    </div>
    {{ $requests->links() }}
@endif
@endsection

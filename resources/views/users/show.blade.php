@extends('layouts.app')
@section('title', $user->name)
@section('content')
<div class="profile-page">
    <section class="profile-overview card" aria-labelledby="profile-heading">
        <div class="profile-summary">
            <x-avatar :user="$user" :size="88" />
            <div>
                <span class="eyebrow">Miembro de la comunidad</span>
                <h1 id="profile-heading">{{ $user->name }}</h1>
                <p class="muted">Miembro desde {{ $user->created_at->format('d/m/Y') }}</p>
            </div>
        </div>

        <div class="profile-reputation" aria-label="Valoraciones recibidas">
            <span class="profile-reputation-label">Valoraciones recibidas</span>
            @if($ratingDetails['averageRating'] !== null)
                <strong>{{ number_format($ratingDetails['averageRating'], 1) }}</strong>
                <span class="rating-stars" aria-label="{{ number_format($ratingDetails['averageRating'], 1) }} de 5 estrellas">
                    {{ str_repeat('★', (int) round($ratingDetails['averageRating'])) }}{{ str_repeat('☆', 5 - (int) round($ratingDetails['averageRating'])) }}
                </span>
            @else
                <strong>—</strong>
                <span class="muted">Todavía sin valoraciones</span>
            @endif
            <span class="muted">{{ $ratingDetails['ratingCount'] }} {{ $ratingDetails['ratingCount'] === 1 ? 'valoración' : 'valoraciones' }}</span>
        </div>
    </section>

    <section class="profile-stat-grid" aria-label="Actividad en la comunidad">
        <article class="profile-stat">
            <strong>{{ $dogCount }}</strong>
            <span>Perros registrados</span>
        </article>
        <article class="profile-stat">
            <strong>{{ $completedAdoptionCount }}</strong>
            <span>Adopciones completadas</span>
        </article>
        <article class="profile-stat">
            <strong>{{ $ratingsGiven->total() }}</strong>
            <span>Valoraciones realizadas</span>
        </article>
        <article class="profile-stat">
            <strong>{{ $ratingDetails['ratingCount'] }}</strong>
            <span>Valoraciones recibidas</span>
        </article>
    </section>

    <nav class="profile-section-nav" aria-label="Secciones del perfil">
        <a href="#my-dogs">Mis perros</a>
        <a href="#adoption-history">Historial de adopciones</a>
        <a href="#ratings-given">Valoraciones realizadas</a>
        <a href="#ratings-received">Valoraciones recibidas</a>
    </nav>

    <section id="my-dogs" class="section-block" aria-labelledby="my-dogs-heading">
        <div class="section-heading">
            <div>
                <h2 id="my-dogs-heading">Mis perros</h2>
                <p>Perros registrados actualmente por este miembro de PawCare.</p>
            </div>
        </div>

        @if($dogs->isNotEmpty())
            <div class="profile-card-grid">
                @foreach($dogs as $dog)
                    <article class="profile-content-card">
                        @if($dog->photo_urls !== [])
                            <img class="profile-card-image" src="{{ $dog->photo_urls[0] }}" alt="Fotografía de {{ $dog->name }}" loading="lazy">
                        @else
                            <div class="profile-card-image media-placeholder" role="img" aria-label="No hay fotografía disponible para {{ $dog->name }}">🐕</div>
                        @endif
                        <div class="profile-card-body">
                            <h3>{{ $dog->name }}</h3>
                            <dl class="profile-details">
                                <div><dt>Raza</dt><dd>{{ $dog->breed ?: 'No indicada' }}</dd></div>
                                <div><dt>Edad</dt><dd>{{ $dog->age ?? 'No indicada' }}</dd></div>
                                <div><dt>Sexo</dt><dd>{{ $dog->sex_label }}</dd></div>
                                @if($dog->color)
                                    <div><dt>Color</dt><dd>{{ $dog->color }}</dd></div>
                                @endif
                            </dl>
                        </div>
                    </article>
                @endforeach
            </div>
            {{ $dogs->links() }}
        @else
            <div class="empty-state">
                <span class="empty-state-icon" aria-hidden="true">🐕</span>
                <h3>Todavía no hay perros registrados</h3>
                <p>Los perros registrados por este miembro aparecerán aquí.</p>
            </div>
        @endif
    </section>

    <section id="adoption-history" class="section-block" aria-labelledby="adoption-history-heading">
        <div class="section-heading">
            <div>
                <h2 id="adoption-history-heading">Historial de adopciones</h2>
                <p>La actividad real de adopción, separada entre procesos en curso y finalizados.</p>
            </div>
        </div>

        <h3>Adopciones en curso</h3>
        @if($ongoingAdoptions->isNotEmpty())
            <div class="profile-card-grid">
                @foreach($ongoingAdoptions as $adoption)
                    @php
                        $adoptionDog = $adoption->adoptionDog;
                        $isApplicant = $adoption->user_id === $user->id;
                        $role = $isApplicant ? 'Solicitante' : 'Responsable del anuncio';

                        if ($adoption->status === \App\Models\AdoptionRequest::STATUS_PENDING) {
                            $progress = 'Solicitud pendiente';
                            $progressClass = 'badge-warn';
                        } elseif ($adoption->owner_confirmed_at && $adoption->applicant_confirmed_at) {
                            $progress = 'Pendiente de confirmación';
                            $progressClass = 'badge-warn';
                        } elseif ($adoption->owner_confirmed_at || $adoption->applicant_confirmed_at) {
                            $progress = 'Falta la confirmación de una de las partes';
                            $progressClass = 'badge-warn';
                        } elseif ($adoption->status === \App\Models\AdoptionRequest::STATUS_ACCEPTED) {
                            $progress = 'Solicitud aceptada';
                            $progressClass = 'badge-ok';
                        } else {
                            $progress = 'Pendiente de confirmación';
                            $progressClass = 'badge-warn';
                        }
                    @endphp
                    <article class="profile-content-card">
                        @if($adoptionDog->photo_urls !== [])
                            <img class="profile-card-image" src="{{ $adoptionDog->photo_urls[0] }}" alt="Fotografía de {{ $adoptionDog->name }}" loading="lazy">
                        @else
                            <div class="profile-card-image media-placeholder" role="img" aria-label="No hay fotografía disponible para {{ $adoptionDog->name }}">🐾</div>
                        @endif
                        <div class="profile-card-body">
                            <div class="profile-card-meta">
                                <span class="badge {{ $progressClass }}">{{ $progress }}</span>
                                <time datetime="{{ $adoption->created_at->toDateString() }}">Solicitud: {{ $adoption->created_at->format('d/m/Y') }}</time>
                            </div>
                            <h3>{{ $adoptionDog->name }}</h3>
                            <dl class="profile-details">
                                <div><dt>Rol</dt><dd>{{ $role }}</dd></div>
                                @if($adoptionDog->breed)
                                    <div><dt>Raza</dt><dd>{{ $adoptionDog->breed }}</dd></div>
                                @endif
                            </dl>
                            <a class="text-link" href="{{ route('adoption-dogs.show', $adoptionDog) }}">Ver anuncio de adopción</a>
                        </div>
                    </article>
                @endforeach
            </div>
            {{ $ongoingAdoptions->links() }}
        @else
            <div class="empty-state">
                <span class="empty-state-icon" aria-hidden="true">🤝</span>
                <h3>No hay adopciones en curso</h3>
                <p>Las solicitudes pendientes y los procesos pendientes de confirmación aparecerán aquí.</p>
            </div>
        @endif

        <h3>Adopciones completadas</h3>
        @if($adoptionHistory->isNotEmpty())
            <div class="profile-card-grid">
                @foreach($adoptionHistory as $adoption)
                    @php
                        $adoptionDog = $adoption->adoptionDog;
                    @endphp
                    <article class="profile-content-card">
                        @if($adoptionDog->photo_urls !== [])
                            <img class="profile-card-image" src="{{ $adoptionDog->photo_urls[0] }}" alt="Fotografía de {{ $adoptionDog->name }}" loading="lazy">
                        @else
                            <div class="profile-card-image media-placeholder" role="img" aria-label="No hay fotografía disponible para {{ $adoptionDog->name }}">🐾</div>
                        @endif
                        <div class="profile-card-body">
                            <div class="profile-card-meta">
                                <span class="badge badge-ok">{{ $adoption->user_id === $user->id ? 'Adoptada por el usuario' : 'Reubicada por el usuario' }}</span>
                                <time datetime="{{ $adoption->completed_at->toDateString() }}">Completada: {{ $adoption->completed_at->format('d/m/Y') }}</time>
                            </div>
                            <h3>{{ $adoptionDog->name }}</h3>
                            <dl class="profile-details">
                                <div><dt>Rol</dt><dd>{{ $adoption->user_id === $user->id ? 'Solicitante' : 'Responsable del anuncio' }}</dd></div>
                                @if($adoptionDog->breed)
                                    <div><dt>Raza</dt><dd>{{ $adoptionDog->breed }}</dd></div>
                                @endif
                                @if($adoptionDog->city)
                                    <div><dt>Ciudad</dt><dd>{{ $adoptionDog->city }}</dd></div>
                                @endif
                            </dl>
                            <a class="text-link" href="{{ route('adoption-dogs.show', $adoptionDog) }}">Ver detalles públicos</a>
                        </div>
                    </article>
                @endforeach
            </div>
            {{ $adoptionHistory->links() }}
        @else
            <div class="empty-state">
                <span class="empty-state-icon" aria-hidden="true">🤝</span>
                <h3>Todavía no hay adopciones completadas</h3>
                <p>Solo aparecerán las adopciones confirmadas por ambas partes.</p>
            </div>
        @endif
    </section>

    <section id="ratings-given" class="section-block" aria-labelledby="ratings-given-heading">
        <div class="section-heading">
            <div>
                <h2 id="ratings-given-heading">Valoraciones realizadas</h2>
                <p>Reseñas que este miembro ha escrito sobre lugares, eventos y personas de PawCare.</p>
            </div>
        </div>

        @if($ratingsGiven->isNotEmpty())
            <div class="profile-rating-list">
                @foreach($ratingsGiven as $rating)
                    @php
                        $rateable = $rating->rateable;
                        $targetType = match (true) {
                        $rateable instanceof \App\Models\Park => 'Parque',
                        $rateable instanceof \App\Models\VeterinaryCenter => 'Centro veterinario',
                        $rateable instanceof \App\Models\Event => 'Evento',
                        $rateable instanceof \App\Models\User => 'Usuario',
                        };
                        $targetName = $rateable instanceof \App\Models\Event ? $rateable->title : $rateable->name;
                        $targetUrl = match (true) {
                            $rateable instanceof \App\Models\Park => route('parks.show', $rateable),
                            $rateable instanceof \App\Models\VeterinaryCenter => route('veterinary-centers.show', $rateable),
                            $rateable instanceof \App\Models\Event => route('events.show', $rateable),
                            $rateable instanceof \App\Models\User => route('users.show', $rateable),
                        };
                    @endphp
                    <article class="profile-rating-card">
                        <div class="profile-rating-meta">
                            <span class="badge">{{ $targetType }}</span>
                            <span class="badge">{{ $rating->verification_type_label }}</span>
                            <span class="rating-stars" aria-label="{{ $rating->score }} de 5 estrellas">
                                {{ str_repeat('★', $rating->score) }}{{ str_repeat('☆', 5 - $rating->score) }}
                            </span>
                            <time datetime="{{ $rating->created_at->toDateString() }}">{{ $rating->created_at->format('d/m/Y') }}</time>
                        </div>
                        <h3><a href="{{ $targetUrl }}">{{ $targetName }}</a></h3>
                        @if($rating->comment)
                            <p>{{ $rating->comment }}</p>
                        @endif
                    </article>
                @endforeach
            </div>
            {{ $ratingsGiven->links() }}
        @else
            <div class="empty-state">
                <span class="empty-state-icon" aria-hidden="true">⭐</span>
                <h3>Todavía no hay valoraciones escritas</h3>
                <p>Las reseñas escritas por este miembro aparecerán aquí.</p>
            </div>
        @endif
    </section>

    <section id="ratings-received" class="section-block" aria-label="Valoraciones recibidas">
        <x-ratings :model="$user" :details="$ratingDetails" heading="Valoraciones recibidas" />
        {{ $ratingsReceived->links() }}
    </section>
</div>
@endsection

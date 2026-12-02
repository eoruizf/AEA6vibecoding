@props(['model', 'details', 'heading' => 'Valoraciones'])
@php
    $rating = $details['userRating'];
    $roundedAverage = $details['averageRating'] !== null ? (int) round($details['averageRating']) : 0;
    $headingId = 'ratings-heading-'.$model->getMorphClass().'-'.$model->getKey();
@endphp

<section class="rating-section" aria-labelledby="{{ $headingId }}" data-rating-section>
    <div class="section-heading">
        <div>
            <span class="eyebrow">{{ $model instanceof \App\Models\User ? 'Completed Adoption' : 'Community Review' }}</span>
            <h2 id="{{ $headingId }}">{{ $heading }}</h2>
        </div>
        @unless($model instanceof \App\Models\User)
            <span class="badge">Community Review</span>
        @endunless
    </div>
    @unless($model instanceof \App\Models\User)
        <p class="muted">Opiniones comunitarias; no representan una visita, servicio o asistencia verificados.</p>
    @endunless

    <div class="rating-overview">
        <strong class="rating-average" data-rating-average>{{ $details['averageRating'] !== null ? number_format($details['averageRating'], 1) : '—' }}</strong>
        <div>
            <span class="rating-stars rating-stars-large" data-rating-stars aria-label="{{ $details['averageRating'] !== null ? number_format($details['averageRating'], 1) : 'Sin' }} de 5 estrellas">{{ str_repeat('★', $roundedAverage) }}{{ str_repeat('☆', 5 - $roundedAverage) }}</span>
            <p class="muted" data-rating-count>{{ $details['ratingCount'] }} {{ $details['ratingCount'] === 1 ? 'valoración' : 'valoraciones' }}</p>
        </div>
    </div>

    @if($details['canRate'] || $details['canUpdateRating'])
        <div class="rating-form-card">
            <h3 data-rating-form-title>{{ $rating ? 'Edita tu valoración' : 'Comparte tu valoración' }}</h3>
            <form method="POST" action="{{ $rating ? route('ratings.update', $rating) : route('ratings.store', [$model->getMorphClass(), $model->getKey()]) }}" data-async-form data-async-type="rating" data-create-url="{{ route('ratings.store', [$model->getMorphClass(), $model->getKey()]) }}">
                @csrf
                @if($rating)
                    @method('PATCH')
                @endif
                <label for="rating-score">Puntuación</label>
                <select id="rating-score" name="score" required aria-describedby="rating-score-help rating-score-error" data-field-name="score">
                    @foreach(range(5, 1) as $score)
                        <option value="{{ $score }}" @selected((int) old('score', $rating?->score ?? 5) === $score)>{{ $score }} {{ $score === 1 ? 'estrella' : 'estrellas' }}</option>
                    @endforeach
                </select>
                <p id="rating-score-help" class="field-help">Elige una puntuación de una a cinco estrellas.</p>
                <span class="field-error" id="rating-score-error" data-field-error="score" role="alert" aria-live="assertive"></span>

                <label for="rating-comment">Comentario <span class="muted">(opcional)</span></label>
                <textarea id="rating-comment" name="comment" rows="4" maxlength="2000" placeholder="Comparte una opinión respetuosa y útil..." aria-describedby="rating-comment-error" data-field-name="comment">{{ old('comment', $rating?->comment ?? '') }}</textarea>
                <span class="field-error" id="rating-comment-error" data-field-error="comment" role="alert" aria-live="assertive"></span>
                <div class="form-actions">
                    <button class="btn btn-primary-action" type="submit">
                        <i class="bi bi-star-fill" aria-hidden="true"></i>
                        <span data-submit-label>{{ $rating ? 'Actualizar valoración' : 'Publicar valoración' }}</span>
                        <span class="loading-indicator" data-loading-indicator hidden aria-hidden="true"> · Guardando…</span>
                    </button>
                </div>
                <p class="async-feedback" data-async-feedback aria-live="polite"></p>
            </form>

            <form method="POST" action="{{ $rating ? route('ratings.destroy', $rating) : '#' }}" class="rating-delete-form" data-async-form data-async-type="rating-delete" data-rating-delete-form @if(!$rating) hidden @endif onsubmit="return confirm('¿Eliminar tu valoración?')">
                @csrf
                @if($rating)
                    @method('DELETE')
                @endif
                <button class="btn btn-danger btn-small" type="submit">
                    <span data-submit-label>Eliminar mi valoración</span>
                    <span class="loading-indicator" data-loading-indicator hidden aria-hidden="true"> · Eliminando…</span>
                </button>
                <span class="async-feedback" data-async-feedback aria-live="polite"></span>
            </form>
        </div>
    @elseif(auth()->guest())
        <p class="eligibility-notice"><a href="{{ route('login') }}">Inicia sesión</a> para compartir una valoración.</p>
    @elseif($model instanceof \App\Models\User)
        <p class="eligibility-notice">Las valoraciones entre usuarios solo están disponibles después de una adopción completada y confirmada por ambas partes.</p>
    @elseif($model instanceof \App\Models\Event)
        <p class="eligibility-notice">Este evento admite valoraciones comunitarias solo después de su finalización y si no ha sido cancelado.</p>
    @endif

    <div class="review-list">
        <h3>Opiniones recientes</h3>
        <div data-review-list>
            @foreach($details['ratings'] as $rating)
                @include('components._review', ['rating' => $rating])
            @endforeach
            <div class="empty-state empty-state-compact" data-ratings-empty @if($details['ratings']->isNotEmpty()) hidden @endif>
                <h3>Todavía no hay valoraciones</h3>
                <p>Cuando alguien comparta su opinión, aparecerá aquí.</p>
            </div>
        </div>
        @if($details['ratingCount'] > $details['ratings']->count())
            <p class="muted" data-ratings-limit>Se muestran las 10 opiniones más recientes.</p>
        @else
            <p class="muted" data-ratings-limit hidden>Se muestran las 10 opiniones más recientes.</p>
        @endif
    </div>
</section>

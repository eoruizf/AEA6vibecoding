@props(['model'])
@php
    $user  = auth()->user();
    $type  = $model->getMorphClass();
    $likes = $model->likes_count ?? $model->likes()->count();
    $coms  = $model->comments_count ?? $model->comments()->count();
    $liked = $model->isLikedBy($user);
    $faved = $model->isFavoritedBy($user);
@endphp
<div class="interactions" role="group" aria-label="Me gusta y favoritos">
    <div class="interaction-buttons">
    @auth
        <form method="POST" action="{{ route('likes.toggle', [$type, $model->id]) }}" data-async-form data-async-type="interaction" data-interaction="like">
            @csrf
            <button class="interaction-icon-button like-button {{ $liked ? 'is-active' : '' }}" type="submit" aria-pressed="{{ $liked ? 'true' : 'false' }}" aria-label="{{ $liked ? 'Quitar me gusta' : 'Marcar me gusta' }} · {{ $likes }}" data-interaction-button data-liked="{{ $liked ? 'true' : 'false' }}">
                <svg aria-hidden="true" data-interaction-icon viewBox="0 0 24 24">
                    <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z" fill="{{ $liked ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                </svg>
                <span data-interaction-count>{{ $likes }}</span>
            </button>
            <span class="async-feedback" data-async-feedback aria-live="polite"></span>
        </form>
        <form method="POST" action="{{ route('favorites.toggle', [$type, $model->id]) }}" data-async-form data-async-type="interaction" data-interaction="favorite">
            @csrf
            <button class="interaction-icon-button favorite-button {{ $faved ? 'is-active' : '' }}" type="submit" aria-pressed="{{ $faved ? 'true' : 'false' }}" aria-label="{{ $faved ? 'Quitar de favoritos' : 'Guardar elemento' }}" data-interaction-button data-favorited="{{ $faved ? 'true' : 'false' }}">
                <svg aria-hidden="true" data-interaction-icon viewBox="0 0 24 24">
                    <path d="M6 3h12a1 1 0 0 1 1 1v17l-7-4-7 4V4a1 1 0 0 1 1-1z" fill="{{ $faved ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                </svg>
            </button>
            <span class="async-feedback" data-async-feedback aria-live="polite"></span>
        </form>
    @else
        <a class="interaction-icon-button" href="{{ route('login') }}" aria-label="Inicia sesión para marcar me gusta">
            <svg aria-hidden="true" viewBox="0 0 24 24">
                <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
            </svg>
            <span>{{ $likes }}cv</span>
        </a>
        <a class="interaction-icon-button" href="{{ route('login') }}" aria-label="Inicia sesión para guardar este elemento">
            <svg aria-hidden="true" viewBox="0 0 24 24">
                <path d="M6 3h12a1 1 0 0 1 1 1v17l-7-4-7 4V4a1 1 0 0 1 1-1z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
            </svg>
        </a>
    @endauth
    </div>
    <a class="muted interaction-comment-count" href="#comments"><span style="font-size: 2em;" aria-hidden="true">🗩</span> <span data-comment-count="{{ $type }}:{{ $model->id }}">{{ $coms }} </span></a>
</div>
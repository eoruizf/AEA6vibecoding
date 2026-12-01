@props(['model'])
@php
    $user  = auth()->user();
    $type  = $model->getMorphClass();
    $likes = $model->likes_count ?? $model->likes()->count();
    $coms  = $model->comments_count ?? $model->comments()->count();
    $liked = $model->isLikedBy($user);
    $faved = $model->isFavoritedBy($user);
@endphp
<div class="row interactions" role="group" aria-label="Interacciones">
    @auth
        <form method="POST" action="{{ route('likes.toggle', [$type, $model->id]) }}" data-async-form data-async-type="interaction" data-interaction="like">
            @csrf
            <button class="btn {{ $liked ? '' : 'btn-outline' }}" type="submit" aria-pressed="{{ $liked ? 'true' : 'false' }}" aria-label="{{ $liked ? 'Quitar me gusta' : 'Marcar me gusta' }} · {{ $likes }}" data-interaction-button data-liked="{{ $liked ? 'true' : 'false' }}">
                <span aria-hidden="true" data-interaction-icon>{{ $liked ? '❤️' : '🤍' }}</span>
                <span data-interaction-count>{{ $likes }}</span>
            </button>
            <span class="async-feedback" data-async-feedback aria-live="polite"></span>
        </form>
        <form method="POST" action="{{ route('favorites.toggle', [$type, $model->id]) }}" data-async-form data-async-type="interaction" data-interaction="favorite">
            @csrf
            <button class="btn {{ $faved ? '' : 'btn-outline' }}" type="submit" aria-pressed="{{ $faved ? 'true' : 'false' }}" aria-label="{{ $faved ? 'Quitar de favoritos' : 'Añadir a favoritos' }}" data-interaction-button data-favorited="{{ $faved ? 'true' : 'false' }}">
                <span aria-hidden="true" data-interaction-icon>{{ $faved ? '⭐' : '☆' }}</span>
                <span data-interaction-label>{{ $faved ? 'Guardado' : 'Guardar' }}</span>
            </button>
            <span class="async-feedback" data-async-feedback aria-live="polite"></span>
        </form>
    @else
        <span class="muted"><span aria-hidden="true">🤍</span> {{ $likes }} · <a href="{{ route('login') }}">Inicia sesión para interactuar</a></span>
    @endauth
    <a class="muted" href="#comments"><span aria-hidden="true">💬</span> <span data-comment-count="{{ $type }}:{{ $model->id }}">{{ $coms }} {{ $coms === 1 ? 'comentario' : 'comentarios' }}</span></a>
</div>
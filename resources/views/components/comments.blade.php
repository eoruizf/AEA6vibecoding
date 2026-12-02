@props(['model'])
@php $type = $model->getMorphClass(); @endphp
@php($comments = $model->comments()->with('user')->latest()->get())
<section id="comments" class="comments-section" aria-labelledby="comments-heading">
    <h2 id="comments-heading">Comentarios</h2>

    @auth
        <form method="POST" action="{{ route('comments.store', [$type, $model->id]) }}" data-async-form data-async-type="comment" data-comment-list-id="comment-list-{{ $type }}-{{ $model->id }}">
            @csrf
            <label for="new-comment-{{ $type }}-{{ $model->id }}">Escribe un comentario</label>
            <textarea id="new-comment-{{ $type }}-{{ $model->id }}" name="body" rows="3" maxlength="1000" placeholder="Comparte algo útil y respetuoso..." required aria-describedby="new-comment-error-{{ $type }}-{{ $model->id }}">{{ old('body') }}</textarea>
            <span class="field-error" id="new-comment-error-{{ $type }}-{{ $model->id }}" data-field-error="body" role="alert" aria-live="assertive"></span>
            <div class="form-actions">
                <button class="btn btn-primary-action" type="submit">
                    <i class="bi bi-send" aria-hidden="true"></i>
                    <span data-submit-label>Publicar comentario</span>
                    <span class="loading-indicator" data-loading-indicator hidden aria-hidden="true"> · Enviando…</span>
                </button>
            </div>
            <p class="async-feedback" data-async-feedback aria-live="polite"></p>
        </form>
    @else
        <p class="muted"><a href="{{ route('login') }}">Inicia sesión</a> para comentar.</p>
    @endauth

    <div class="comment-list" id="comment-list-{{ $type }}-{{ $model->id }}" data-comment-list="{{ $type }}:{{ $model->id }}" aria-live="polite">
        @foreach($comments as $comment)
            @include('components._comment', ['comment' => $comment])
        @endforeach
        <p class="muted" data-comments-empty @if($comments->isNotEmpty()) hidden @endif>Todavía no hay comentarios.</p>
    </div>
</section>
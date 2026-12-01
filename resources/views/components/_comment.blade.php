<article class="comment" data-comment-id="{{ $comment->id }}">
    <div class="comment-meta">
        <x-avatar :user="$comment->user" :size="28" />
        <strong>{{ $comment->user->name }}</strong>
        <span class="muted">{{ $comment->created_at->diffForHumans() }}</span>
        @can('delete', $comment)
            <form class="comment-delete" method="POST" action="{{ route('comments.destroy', $comment) }}" data-async-form data-async-type="comment-delete" onsubmit="return confirm('¿Eliminar comentario?')">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger btn-small" type="submit" aria-label="Eliminar comentario de {{ $comment->user->name }}">
                    <span data-submit-label>Eliminar</span>
                    <span class="loading-indicator" data-loading-indicator hidden aria-hidden="true"> · Eliminando…</span>
                </button>
                <span class="async-feedback" data-async-feedback aria-live="polite"></span>
            </form>
        @endcan
    </div>
    <p>{{ $comment->body }}</p>
</article>

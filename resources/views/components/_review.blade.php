<article class="review-card" data-rating-id="{{ $rating->id }}">
    <div class="review-meta">
        <x-avatar :user="$rating->rater" :size="36" />
        <div class="review-author">
            <a href="{{ route('users.show', $rating->rater) }}"><strong>{{ $rating->rater->name }}</strong></a>
            <span class="muted">{{ $rating->created_at->format('d/m/Y') }}</span>
        </div>
        <span class="rating-stars" aria-label="{{ $rating->score }} de 5 estrellas">{{ str_repeat('★', $rating->score) }}{{ str_repeat('☆', 5 - $rating->score) }}</span>
        <span class="badge">{{ $rating->verification_type_label }}</span>
    </div>
    @if($rating->comment)
        <p class="review-comment">{{ $rating->comment }}</p>
    @endif
</article>

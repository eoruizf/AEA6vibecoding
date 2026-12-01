@extends('layouts.app')
@section('title', $user->name)
@section('content')
<div class="profile-page">
    <section class="profile-overview card" aria-labelledby="profile-heading">
        <div class="profile-summary">
            <x-avatar :user="$user" :size="88" />
            <div>
                <span class="eyebrow">Community member</span>
                <h1 id="profile-heading">{{ $user->name }}</h1>
                <p class="muted">Member since {{ $user->created_at->format('d/m/Y') }}</p>
            </div>
        </div>

        <div class="profile-reputation" aria-label="Ratings received">
            <span class="profile-reputation-label">Ratings received</span>
            @if($ratingDetails['averageRating'] !== null)
                <strong>{{ number_format($ratingDetails['averageRating'], 1) }}</strong>
                <span class="rating-stars" aria-label="{{ number_format($ratingDetails['averageRating'], 1) }} out of 5 stars">
                    {{ str_repeat('★', (int) round($ratingDetails['averageRating'])) }}{{ str_repeat('☆', 5 - (int) round($ratingDetails['averageRating'])) }}
                </span>
            @else
                <strong>—</strong>
                <span class="muted">No ratings yet</span>
            @endif
            <span class="muted">{{ $ratingDetails['ratingCount'] }} {{ $ratingDetails['ratingCount'] === 1 ? 'rating' : 'ratings' }}</span>
        </div>
    </section>

    <section class="profile-stat-grid" aria-label="Community activity">
        <article class="profile-stat">
            <strong>{{ $dogCount }}</strong>
            <span>Currently owned dogs</span>
        </article>
        <article class="profile-stat">
            <strong>{{ $completedAdoptionCount }}</strong>
            <span>Completed adoptions</span>
        </article>
        <article class="profile-stat">
            <strong>{{ $ratingsGiven->total() }}</strong>
            <span>Ratings given</span>
        </article>
        <article class="profile-stat">
            <strong>{{ $ratingDetails['ratingCount'] }}</strong>
            <span>Ratings received</span>
        </article>
    </section>

    <nav class="profile-section-nav" aria-label="Profile sections">
        <a href="#my-dogs">My Dogs</a>
        <a href="#adoption-history">Adoption History</a>
        <a href="#ratings-given">Ratings Given</a>
        <a href="#ratings-received">Ratings Received</a>
    </nav>

    <section id="my-dogs" class="section-block" aria-labelledby="my-dogs-heading">
        <div class="section-heading">
            <div>
                <h2 id="my-dogs-heading">My Dogs</h2>
                <p>Dogs currently registered to this PawCare member.</p>
            </div>
        </div>

        @if($dogs->isNotEmpty())
            <div class="profile-card-grid">
                @foreach($dogs as $dog)
                    <article class="profile-content-card">
                        @if($dog->photo_urls !== [])
                            <img class="profile-card-image" src="{{ $dog->photo_urls[0] }}" alt="Photo of {{ $dog->name }}" loading="lazy">
                        @else
                            <div class="profile-card-image media-placeholder" role="img" aria-label="No photo available for {{ $dog->name }}">🐕</div>
                        @endif
                        <div class="profile-card-body">
                            <h3>{{ $dog->name }}</h3>
                            <dl class="profile-details">
                                <div><dt>Breed</dt><dd>{{ $dog->breed ?: 'Not specified' }}</dd></div>
                                <div><dt>Age</dt><dd>{{ $dog->age ?? 'Not specified' }}</dd></div>
                                <div><dt>Sex</dt><dd>{{ $dog->sex_label }}</dd></div>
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
                <h3>No dogs registered yet</h3>
                <p>Dogs this member currently owns will appear here.</p>
            </div>
        @endif
    </section>

    <section id="adoption-history" class="section-block" aria-labelledby="adoption-history-heading">
        <div class="section-heading">
            <div>
                <h2 id="adoption-history-heading">Adoption History</h2>
                <p>Only adoptions completed after confirmation by both participants are shown.</p>
            </div>
        </div>

        @if($adoptionHistory->isNotEmpty())
            <div class="profile-card-grid">
                @foreach($adoptionHistory as $adoption)
                    @php
                        $adoptionDog = $adoption->adoptionDog;
                    @endphp
                    <article class="profile-content-card">
                        @if($adoptionDog->photo_urls !== [])
                            <img class="profile-card-image" src="{{ $adoptionDog->photo_urls[0] }}" alt="Photo of {{ $adoptionDog->name }}" loading="lazy">
                        @else
                            <div class="profile-card-image media-placeholder" role="img" aria-label="No photo available for {{ $adoptionDog->name }}">🐾</div>
                        @endif
                        <div class="profile-card-body">
                            <div class="profile-card-meta">
                                <span class="badge">{{ $adoption->user_id === $user->id ? 'Adopted' : 'Rehomed' }}</span>
                                <time datetime="{{ $adoption->completed_at->toDateString() }}">Completed {{ $adoption->completed_at->format('d/m/Y') }}</time>
                            </div>
                            <h3>{{ $adoptionDog->name }}</h3>
                            <dl class="profile-details">
                                <div><dt>Breed</dt><dd>{{ $adoptionDog->breed ?: 'Not specified' }}</dd></div>
                                <div><dt>Age</dt><dd>{{ $adoptionDog->age ?? 'Not specified' }}</dd></div>
                                <div><dt>Sex</dt><dd>{{ $adoptionDog->sex_label }}</dd></div>
                                @if($adoptionDog->city)
                                    <div><dt>City</dt><dd>{{ $adoptionDog->city }}</dd></div>
                                @endif
                            </dl>
                            <a class="text-link" href="{{ route('adoption-dogs.show', $adoptionDog) }}">View public adoption details</a>
                        </div>
                    </article>
                @endforeach
            </div>
            {{ $adoptionHistory->links() }}
        @else
            <div class="empty-state">
                <span class="empty-state-icon" aria-hidden="true">🤝</span>
                <h3>No completed adoptions yet</h3>
                <p>Adoptions appear here only after both participants have confirmed completion.</p>
            </div>
        @endif
    </section>

    <section id="ratings-given" class="section-block" aria-labelledby="ratings-given-heading">
        <div class="section-heading">
            <div>
                <h2 id="ratings-given-heading">Ratings Given</h2>
                <p>Reviews this member has written about PawCare places, events and people.</p>
            </div>
        </div>

        @if($ratingsGiven->isNotEmpty())
            <div class="profile-rating-list">
                @foreach($ratingsGiven as $rating)
                    @php
                        $rateable = $rating->rateable;
                        $targetType = match (true) {
                            $rateable instanceof \App\Models\Park => 'Park',
                            $rateable instanceof \App\Models\VeterinaryCenter => 'Veterinary Center',
                            $rateable instanceof \App\Models\Event => 'Event',
                            $rateable instanceof \App\Models\User => 'User',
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
                            <span class="rating-stars" aria-label="{{ $rating->score }} out of 5 stars">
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
                <h3>No ratings written yet</h3>
                <p>Reviews written by this member will appear here.</p>
            </div>
        @endif
    </section>

    <section id="ratings-received" class="section-block" aria-label="Ratings Received">
        <x-ratings :model="$user" :details="$ratingDetails" heading="Ratings Received" />
        {{ $ratingsReceived->links() }}
    </section>
</div>
@endsection

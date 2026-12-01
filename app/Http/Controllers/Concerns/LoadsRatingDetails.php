<?php

namespace App\Http\Controllers\Concerns;

use App\Models\Rating;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

trait LoadsRatingDetails
{
    /**
     * @return array{
     *     ratings: Collection<int, Rating>,
     *     ratingCount: int,
     *     averageRating: float|null,
     *     userRating: Rating|null,
     *     canRate: bool,
     *     canUpdateRating: bool
     * }
     */
    private function ratingDetails(Model $rateable, ?User $viewer): array
    {
        $rateable->loadCount('ratings')->loadAvg('ratings', 'score');
        $rateable->load([
            'ratings' => fn ($query) => $query->with('rater')->latest()->limit(10),
        ]);

        $userRating = $viewer?->ratingsGiven()
            ->where('rateable_type', $rateable->getMorphClass())
            ->where('rateable_id', $rateable->getKey())
            ->first();

        return [
            'ratings' => $rateable->getRelation('ratings'),
            'ratingCount' => (int) $rateable->getAttribute('ratings_count'),
            'averageRating' => $rateable->getAttribute('ratings_avg_score') !== null
                ? (float) $rateable->getAttribute('ratings_avg_score')
                : null,
            'userRating' => $userRating,
            'canRate' => $viewer?->can('rate', $rateable) ?? false,
            'canUpdateRating' => $userRating !== null && ($viewer?->can('update', $userRating) ?? false),
        ];
    }
}

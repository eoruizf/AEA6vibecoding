<?php

namespace App\Http\Controllers;

use App\Models\AdoptionRequest;
use App\Models\Event;
use App\Models\Park;
use App\Models\Rating;
use App\Models\User;
use App\Models\VeterinaryCenter;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\View\View;

class UserProfileController extends Controller
{
    public function show(User $user): View
    {
        $viewer = request()->user();

        $dogs = $user->dogs()
            ->select(['id', 'user_id', 'name', 'breed', 'date_of_birth', 'sex', 'color', 'photos', 'created_at'])
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(8, ['*'], 'dogs_page');

        $completedAdoptionsQuery = $this->completedAdoptionsFor($user);
        $completedAdoptionCount = (clone $completedAdoptionsQuery)->count();
        $adoptionHistory = (clone $completedAdoptionsQuery)
            ->with('adoptionDog:id,user_id,name,date_of_birth,breed,sex,color,city,photos')
            ->orderByDesc('completed_at')
            ->orderByDesc('id')
            ->paginate(8, ['*'], 'adoptions_page');

        $ongoingAdoptionsQuery = $this->ongoingAdoptionsFor($user);
        $ongoingAdoptionCount = (clone $ongoingAdoptionsQuery)->count();
        $ongoingAdoptions = (clone $ongoingAdoptionsQuery)
            ->with('adoptionDog:id,user_id,name,date_of_birth,breed,sex,color,city,photos')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(8, ['*'], 'ongoing_adoptions_page');

        $ratingsGiven = $this->ratingsGivenBy($user)
            ->with('rateable')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(10, ['*'], 'ratings_given_page');

        $ratingsReceivedQuery = $this->ratingsReceivedBy($user);
        $averageRating = (clone $ratingsReceivedQuery)->avg('score');
        $ratingsReceived = (clone $ratingsReceivedQuery)
            ->with('rater')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(10, ['*'], 'ratings_received_page');

        $userRating = $viewer?->ratingsGiven()
            ->where('rateable_type', $user->getMorphClass())
            ->where('rateable_id', $user->getKey())
            ->first();

        $ratingDetails = [
            'ratings' => $ratingsReceived->getCollection(),
            'ratingCount' => (int) $ratingsReceived->total(),
            'averageRating' => $averageRating !== null ? (float) $averageRating : null,
            'userRating' => $userRating,
            'canRate' => $viewer?->can('rate', $user) ?? false,
            'canUpdateRating' => $userRating !== null && ($viewer?->can('update', $userRating) ?? false),
        ];

        return view('users.show', [
            'user' => $user,
            'dogs' => $dogs,
            'dogCount' => $user->dogs()->count(),
            'adoptionHistory' => $adoptionHistory,
            'completedAdoptionCount' => $completedAdoptionCount,
            'ongoingAdoptions' => $ongoingAdoptions,
            'ongoingAdoptionCount' => $ongoingAdoptionCount,
            'ratingsGiven' => $ratingsGiven,
            'ratingsReceived' => $ratingsReceived,
            'ratingDetails' => $ratingDetails,
        ]);
    }

    private function completedAdoptionsFor(User $user): Builder
    {
        return $this->whereCompletedAndConfirmed(AdoptionRequest::query())
            ->whereHas('adoptionDog')
            ->where(function (Builder $query) use ($user): void {
                $query->where('user_id', $user->id)
                    ->orWhereHas('adoptionDog', fn (Builder $dogs) => $dogs->where('user_id', $user->id));
            });
    }

    private function ongoingAdoptionsFor(User $user): Builder
    {
        return AdoptionRequest::query()
            ->whereIn('status', [
                AdoptionRequest::STATUS_PENDING,
                AdoptionRequest::STATUS_ACCEPTED,
                AdoptionRequest::STATUS_COMPLETED,
            ])
            ->where(function (Builder $query): void {
                $query->whereNull('owner_confirmed_at')
                    ->orWhereNull('applicant_confirmed_at')
                    ->orWhereNull('completed_at');
            })
            ->whereHas('adoptionDog')
            ->where(function (Builder $query) use ($user): void {
                $query->where('user_id', $user->id)
                    ->orWhereHas('adoptionDog', fn (Builder $dogs) => $dogs->where('user_id', $user->id));
            });
    }

    private function ratingsGivenBy(User $profile): HasMany
    {
        return $profile->ratingsGiven()
            ->where(function (Builder $ratings) use ($profile): void {
                $ratings->where(function (Builder $communityRatings): void {
                    $communityRatings
                        ->where('verification_type', Rating::VERIFICATION_COMMUNITY)
                        ->whereHasMorph('rateable', [Event::class, Park::class, VeterinaryCenter::class]);
                })->orWhere(function (Builder $adoptionRatings) use ($profile): void {
                    $adoptionRatings
                        ->where('verification_type', Rating::VERIFICATION_COMPLETED_ADOPTION)
                        ->whereHasMorph('rateable', [User::class], function (Builder $ratees) use ($profile): void {
                            $ratees->where('id', '!=', $profile->id)
                                ->where(function (Builder $ratee) use ($profile): void {
                                    $ratee->whereHas('adoptionDogs', function (Builder $dogs) use ($profile): void {
                                        $dogs->whereHas('requests', function (Builder $requests) use ($profile): void {
                                            $this->whereCompletedAndConfirmed($requests)
                                                ->where('user_id', $profile->id);
                                        });
                                    })->orWhereHas('adoptionRequests', function (Builder $requests) use ($profile): void {
                                        $this->whereCompletedAndConfirmed($requests)
                                            ->whereHas('adoptionDog', fn (Builder $dogs) => $dogs->where('user_id', $profile->id));
                                    });
                                });
                        });
                });
            });
    }

    private function ratingsReceivedBy(User $profile): MorphMany
    {
        return $profile->ratingsReceived()
            ->where('verification_type', Rating::VERIFICATION_COMPLETED_ADOPTION)
            ->where('rater_id', '!=', $profile->id)
            ->whereHas('rater', function (Builder $raters) use ($profile): void {
                $raters->where(function (Builder $rater) use ($profile): void {
                    $rater->whereHas('adoptionRequests', function (Builder $requests) use ($profile): void {
                        $this->whereCompletedAndConfirmed($requests)
                            ->whereHas('adoptionDog', fn (Builder $dogs) => $dogs->where('user_id', $profile->id));
                    })->orWhereHas('adoptionDogs', function (Builder $dogs) use ($profile): void {
                        $dogs->whereHas('requests', function (Builder $requests) use ($profile): void {
                            $this->whereCompletedAndConfirmed($requests)
                                ->where('user_id', $profile->id);
                        });
                    });
                });
            });
    }

    private function whereCompletedAndConfirmed(Builder $query): Builder
    {
        return $query
            ->where('status', AdoptionRequest::STATUS_COMPLETED)
            ->whereNotNull('owner_confirmed_at')
            ->whereNotNull('applicant_confirmed_at')
            ->whereNotNull('completed_at');
    }
}

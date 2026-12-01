<?php

namespace App\Policies;

use App\Models\AdoptionRequest;
use App\Models\Event;
use App\Models\Park;
use App\Models\Rating;
use App\Models\User;
use App\Models\VeterinaryCenter;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class RatingPolicy
{
    public function rate(User $user, Model $rateable): bool
    {
        if ($rateable instanceof Park || $rateable instanceof VeterinaryCenter) {
            return true;
        }

        if ($rateable instanceof Event) {
            $end = $rateable->ends_at ?? $rateable->starts_at;

            return $rateable->status === Event::STATUS_PUBLISHED
                && $rateable->user_id !== $user->id
                && $end !== null
                && $end->isPast();
        }

        if ($rateable instanceof User) {
            return $rateable->isNot($user) && $this->hasCompletedAdoption($user, $rateable);
        }

        return false;
    }

    public function update(User $user, Rating $rating): bool
    {
        $rateable = $rating->rateable;

        return $rating->rater_id === $user->id
            && $rateable instanceof Model
            && $this->rate($user, $rateable);
    }

    public function delete(User $user, Rating $rating): bool
    {
        return $rating->rater_id === $user->id;
    }

    private function hasCompletedAdoption(User $rater, User $ratee): bool
    {
        return AdoptionRequest::query()
            ->where('status', AdoptionRequest::STATUS_COMPLETED)
            ->whereNotNull('owner_confirmed_at')
            ->whereNotNull('applicant_confirmed_at')
            ->whereNotNull('completed_at')
            ->where(function (Builder $query) use ($rater, $ratee): void {
                $query->where(function (Builder $query) use ($rater, $ratee): void {
                    $query->where('user_id', $rater->id)
                        ->whereHas('adoptionDog', fn (Builder $dogs) => $dogs->where('user_id', $ratee->id));
                })->orWhere(function (Builder $query) use ($rater, $ratee): void {
                    $query->where('user_id', $ratee->id)
                        ->whereHas('adoptionDog', fn (Builder $dogs) => $dogs->where('user_id', $rater->id));
                });
            })
            ->exists();
    }
}

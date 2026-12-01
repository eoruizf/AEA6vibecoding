<?php

namespace App\Policies;

use App\Models\AdoptionRequest;
use App\Models\User;

class AdoptionRequestPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, AdoptionRequest $adoptionRequest): bool
    {
        return $adoptionRequest->user_id === $user->id
            || $adoptionRequest->adoptionDog->user_id === $user->id;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, AdoptionRequest $adoptionRequest): bool
    {
        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, AdoptionRequest $adoptionRequest): bool
    {
        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, AdoptionRequest $adoptionRequest): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, AdoptionRequest $adoptionRequest): bool
    {
        return false;
    }

    /**
     * Determine whether the user can manage the model.
     */
    public function manage(User $user, AdoptionRequest $adoptionRequest): bool
    {
        return $adoptionRequest->adoptionDog->user_id === $user->id;
    }

    /**
     * Determine whether the user can accept the model.
     */
    public function accept(User $user, AdoptionRequest $adoptionRequest): bool
    {
        return $adoptionRequest->adoptionDog->user_id === $user->id;
    }

    /**
     * Determine whether the user can reject the model.
     */
    public function reject(User $user, AdoptionRequest $adoptionRequest): bool
    {
        return $adoptionRequest->adoptionDog->user_id === $user->id;
    }

    public function confirmCompletion(User $user, AdoptionRequest $adoptionRequest): bool
    {
        if ($adoptionRequest->status !== AdoptionRequest::STATUS_ACCEPTED) {
            return false;
        }

        $dog = $adoptionRequest->adoptionDog;

        return ($dog->user_id === $user->id && $adoptionRequest->owner_confirmed_at === null)
            || ($adoptionRequest->user_id === $user->id && $adoptionRequest->applicant_confirmed_at === null);
    }
}

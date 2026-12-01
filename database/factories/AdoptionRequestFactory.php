<?php

namespace Database\Factories;

use App\Models\AdoptionDog;
use App\Models\AdoptionRequest;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AdoptionRequest>
 */
class AdoptionRequestFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'adoption_dog_id' => AdoptionDog::factory(),
            'status' => AdoptionRequest::STATUS_PENDING,
            'message' => fake()->optional()->paragraph(),
        ];
    }

    public function accepted(): static
    {
        return $this->state(fn (): array => ['status' => AdoptionRequest::STATUS_ACCEPTED]);
    }

    public function rejected(): static
    {
        return $this->state(fn (): array => ['status' => AdoptionRequest::STATUS_REJECTED]);
    }
}

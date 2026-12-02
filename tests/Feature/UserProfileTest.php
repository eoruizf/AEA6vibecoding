<?php

namespace Tests\Feature;

use App\Models\AdoptionDog;
use App\Models\AdoptionRequest;
use App\Models\Dog;
use App\Models\Event;
use App\Models\Park;
use App\Models\Rating;
use App\Models\User;
use App\Models\VeterinaryCenter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_profile_shows_owned_dogs_and_omits_private_information(): void
    {
        $profile = User::factory()->create([
            'name' => 'Nora Community',
            'email' => 'private-login@example.test',
            'contact_email' => 'private-contact@example.test',
            'contact_phone' => '+34930000000',
        ]);
        $dog = Dog::factory()->for($profile)->create([
            'name' => 'Nala',
            'breed' => 'Podenco',
            'sex' => Dog::SEX_FEMALE,
            'color' => 'Canela',
            'description' => 'PRIVATE-DOG-DESCRIPTION',
            'microchip_number' => 'PRIVATE-MICROCHIP-4455',
        ]);
        Dog::factory()->create(['name' => 'Other Owner Dog']);

        $response = $this->get(route('users.show', $profile));

        $response->assertOk()
            ->assertSee('Nora Community')
            ->assertSee('Miembro desde '.$profile->created_at->format('d/m/Y'))
            ->assertSee('Mis perros')
            ->assertSee('Nala')
            ->assertSee('Podenco')
            ->assertSee('Canela')
            ->assertDontSee('Other Owner Dog')
            ->assertDontSee('PRIVATE-DOG-DESCRIPTION')
            ->assertDontSee('PRIVATE-MICROCHIP-4455')
            ->assertDontSee('private-login@example.test')
            ->assertDontSee('private-contact@example.test')
            ->assertDontSee('+34930000000');

        $response->assertViewHas('dogs', fn ($dogs): bool => $dogs->contains('id', $dog->id));
    }

    public function test_adoption_history_includes_only_bilaterally_confirmed_completed_requests(): void
    {
        $profile = User::factory()->create();
        $owner = User::factory()->create();
        $applicant = User::factory()->create();

        $adoptedDog = AdoptionDog::factory()->create([
            'user_id' => $owner->id,
            'name' => 'Adopted History Dog',
            'status' => 'adopted',
        ]);
        $this->completeAdoption($profile, $adoptedDog);

        $rehomedDog = AdoptionDog::factory()->create([
            'user_id' => $profile->id,
            'name' => 'Rehomed History Dog',
            'status' => 'adopted',
        ]);
        $this->completeAdoption($applicant, $rehomedDog);

        $pendingDog = AdoptionDog::factory()->create(['user_id' => $profile->id, 'name' => 'Pending History Dog']);
        AdoptionRequest::factory()->create([
            'user_id' => $applicant->id,
            'adoption_dog_id' => $pendingDog->id,
            'status' => AdoptionRequest::STATUS_PENDING,
            'message' => 'PRIVATE-ADOPTION-MESSAGE',
        ]);

        $rejectedDog = AdoptionDog::factory()->create(['user_id' => $profile->id, 'name' => 'Rejected History Dog']);
        AdoptionRequest::factory()->rejected()->create([
            'user_id' => $applicant->id,
            'adoption_dog_id' => $rejectedDog->id,
        ]);

        $acceptedDog = AdoptionDog::factory()->create(['user_id' => $profile->id, 'name' => 'Incomplete History Dog']);
        AdoptionRequest::factory()->accepted()->create([
            'user_id' => $applicant->id,
            'adoption_dog_id' => $acceptedDog->id,
        ]);

        $missingApplicantConfirmationDog = AdoptionDog::factory()->create([
            'user_id' => $profile->id,
            'name' => 'Missing Confirmation Dog',
        ]);
        AdoptionRequest::factory()->create([
            'user_id' => $applicant->id,
            'adoption_dog_id' => $missingApplicantConfirmationDog->id,
            'status' => AdoptionRequest::STATUS_COMPLETED,
            'owner_confirmed_at' => now(),
            'completed_at' => now(),
        ]);

        $missingCompletionDateDog = AdoptionDog::factory()->create([
            'user_id' => $profile->id,
            'name' => 'Missing Completion Date Dog',
        ]);
        AdoptionRequest::factory()->create([
            'user_id' => $applicant->id,
            'adoption_dog_id' => $missingCompletionDateDog->id,
            'status' => AdoptionRequest::STATUS_COMPLETED,
            'owner_confirmed_at' => now(),
            'applicant_confirmed_at' => now(),
        ]);

        $response = $this->get(route('users.show', $profile));

        $response->assertOk()
            ->assertSee('Historial de adopciones')
            ->assertSee('Adopciones en curso')
            ->assertSee('Adopciones completadas')
            ->assertSee('Adopted History Dog')
            ->assertSee('Rehomed History Dog')
            ->assertSee('Adoptada por el usuario')
            ->assertSee('Reubicada por el usuario')
            ->assertSee('Pending History Dog')
            ->assertSee('Solicitud pendiente')
            ->assertSee('Incomplete History Dog')
            ->assertSee('Solicitud aceptada')
            ->assertSee('Missing Confirmation Dog')
            ->assertSee('Missing Completion Date Dog')
            ->assertSee('Falta la confirmación de una de las partes')
            ->assertDontSee('Rejected History Dog')
            ->assertDontSee('PRIVATE-ADOPTION-MESSAGE');

        $response->assertViewHas('completedAdoptionCount', 2)
            ->assertViewHas('dogs', fn ($dogs): bool => $dogs->isEmpty());
    }

    public function test_profile_separates_authored_reviews_from_legitimate_reviews_received(): void
    {
        $profile = User::factory()->create(['name' => 'Profile Reviewer']);
        $ratee = User::factory()->create(['name' => 'Adoption Partner']);
        $reviewer = User::factory()->create(['name' => 'Reviewing Partner']);
        $otherReviewer = User::factory()->create();
        $communityReviewer = User::factory()->create();

        $park = Park::query()->create([
            'name' => 'Parc de la Comunitat',
            'address' => 'Carrer Major, 1',
            'city' => 'Sabadell',
        ]);
        $center = VeterinaryCenter::query()->create([
            'name' => 'Centre Veterinari del Barri',
            'address' => 'Carrer Major, 2',
            'city' => 'Sabadell',
        ]);
        $event = Event::factory()->create(['title' => 'Passeig Comunitari']);

        $this->completeAdoption($profile, AdoptionDog::factory()->create([
            'user_id' => $ratee->id,
            'status' => 'adopted',
        ]));
        $this->completeAdoption($reviewer, AdoptionDog::factory()->create([
            'user_id' => $profile->id,
            'status' => 'adopted',
        ]));

        $park->ratings()->create([
            'rater_id' => $profile->id,
            'score' => 5,
            'comment' => 'PROFILE-PARK-REVIEW',
            'verification_type' => Rating::VERIFICATION_COMMUNITY,
        ]);
        $center->ratings()->create([
            'rater_id' => $profile->id,
            'score' => 4,
            'comment' => 'PROFILE-VETERINARY-REVIEW',
            'verification_type' => Rating::VERIFICATION_COMMUNITY,
        ]);
        $event->ratings()->create([
            'rater_id' => $profile->id,
            'score' => 3,
            'comment' => 'PROFILE-EVENT-REVIEW',
            'verification_type' => Rating::VERIFICATION_COMMUNITY,
        ]);
        $ratee->ratings()->create([
            'rater_id' => $profile->id,
            'score' => 5,
            'comment' => 'PROFILE-USER-REVIEW',
            'verification_type' => Rating::VERIFICATION_COMPLETED_ADOPTION,
        ]);

        $park->ratings()->create([
            'rater_id' => $otherReviewer->id,
            'score' => 1,
            'comment' => 'REVIEW-WRITTEN-BY-SOMEONE-ELSE',
            'verification_type' => Rating::VERIFICATION_COMMUNITY,
        ]);
        $profile->ratingsReceived()->create([
            'rater_id' => $reviewer->id,
            'score' => 4,
            'comment' => 'LEGITIMATE-REVIEW-RECEIVED',
            'verification_type' => Rating::VERIFICATION_COMPLETED_ADOPTION,
        ]);
        $profile->ratingsReceived()->create([
            'rater_id' => $otherReviewer->id,
            'score' => 1,
            'comment' => 'UNVERIFIED-REVIEW-RECEIVED',
            'verification_type' => Rating::VERIFICATION_COMPLETED_ADOPTION,
        ]);
        $profile->ratingsReceived()->create([
            'rater_id' => $communityReviewer->id,
            'score' => 1,
            'comment' => 'COMMUNITY-USER-REVIEW',
            'verification_type' => Rating::VERIFICATION_COMMUNITY,
        ]);

        $orphan = new Rating([
            'rater_id' => $profile->id,
            'score' => 1,
            'comment' => 'ORPHANED-RATING',
            'verification_type' => Rating::VERIFICATION_COMMUNITY,
        ]);
        $orphan->rateable_type = 'park';
        $orphan->rateable_id = 999999;
        $orphan->save();

        $response = $this->get(route('users.show', $profile));

        $response->assertOk()
            ->assertSee('Valoraciones realizadas')
            ->assertSee('Valoraciones recibidas')
            ->assertSee('PROFILE-PARK-REVIEW')
            ->assertSee('PROFILE-VETERINARY-REVIEW')
            ->assertSee('PROFILE-EVENT-REVIEW')
            ->assertSee('PROFILE-USER-REVIEW')
            ->assertSee('LEGITIMATE-REVIEW-RECEIVED')
            ->assertSee('Reseña de la comunidad')
            ->assertSee('Adopción completada')
            ->assertDontSee('REVIEW-WRITTEN-BY-SOMEONE-ELSE')
            ->assertDontSee('UNVERIFIED-REVIEW-RECEIVED')
            ->assertDontSee('COMMUNITY-USER-REVIEW')
            ->assertDontSee('ORPHANED-RATING');

        $response->assertViewHas('ratingsGiven', fn ($ratings): bool => $ratings->total() === 4)
            ->assertViewHas('ratingsReceived', fn ($ratings): bool => $ratings->total() === 1);
    }

    public function test_rating_history_is_paginated_with_an_independent_page_parameter(): void
    {
        $profile = User::factory()->create();

        foreach (range(1, 11) as $index) {
            $park = Park::query()->create([
                'name' => 'Parc '.$index,
                'address' => 'Carrer Major, '.$index,
                'city' => 'Sabadell',
            ]);
            $park->ratings()->create([
                'rater_id' => $profile->id,
                'score' => 5,
                'verification_type' => Rating::VERIFICATION_COMMUNITY,
            ]);
        }

        $response = $this->get(route('users.show', $profile).'?ratings_given_page=2');

        $response->assertOk()
            ->assertViewHas('ratingsGiven', fn ($ratings): bool => $ratings->currentPage() === 2
                && $ratings->count() === 1
                && $ratings->total() === 11);
    }

    public function test_empty_profile_sections_render_helpful_empty_states(): void
    {
        $profile = User::factory()->create();

        $response = $this->get(route('users.show', $profile));

        $response->assertOk()
            ->assertSee('Todavía no hay perros registrados')
            ->assertSee('Todavía no hay adopciones completadas')
            ->assertSee('Todavía no hay valoraciones escritas')
            ->assertSee('Todavía no hay valoraciones');
    }

    private function completeAdoption(User $applicant, AdoptionDog $dog): AdoptionRequest
    {
        return AdoptionRequest::factory()->create([
            'user_id' => $applicant->id,
            'adoption_dog_id' => $dog->id,
            'status' => AdoptionRequest::STATUS_COMPLETED,
            'owner_confirmed_at' => now()->subDays(2),
            'applicant_confirmed_at' => now()->subDay(),
            'completed_at' => now()->subDay(),
        ]);
    }
}

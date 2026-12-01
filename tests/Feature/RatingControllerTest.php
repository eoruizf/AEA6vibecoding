<?php

namespace Tests\Feature;

use App\Models\AdoptionDog;
use App\Models\AdoptionRequest;
use App\Models\Event;
use App\Models\Park;
use App\Models\Rating;
use App\Models\User;
use App\Models\VeterinaryCenter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RatingControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_review_a_past_published_event_as_community(): void
    {
        $reviewer = User::factory()->create();
        $event = $this->pastEvent();

        $this->actingAs($reviewer)
            ->post(route('ratings.store', ['event', $event->id]), [
                'score' => 5,
                'comment' => 'Un encuentro muy agradable.',
                'verification_type' => Rating::VERIFICATION_COMPLETED_ADOPTION,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('ratings', [
            'rater_id' => $reviewer->id,
            'rateable_type' => $event->getMorphClass(),
            'rateable_id' => $event->id,
            'score' => 5,
            'verification_type' => Rating::VERIFICATION_COMMUNITY,
        ]);
    }

    public function test_guest_cannot_review_an_event(): void
    {
        $event = $this->pastEvent();

        $this->post(route('ratings.store', ['event', $event->id]), [
            'score' => 4,
        ])->assertRedirect(route('login'));

        $this->assertDatabaseCount('ratings', 0);
    }

    public function test_future_event_cannot_be_reviewed(): void
    {
        $reviewer = User::factory()->create();
        $start = now()->addDays(2);
        $event = Event::factory()->create([
            'starts_at' => $start,
            'ends_at' => $start->copy()->addHours(2),
        ]);

        $this->actingAs($reviewer)
            ->post(route('ratings.store', ['event', $event->id]), ['score' => 4])
            ->assertForbidden();

        $this->assertDatabaseCount('ratings', 0);
    }

    public function test_event_that_has_started_but_not_ended_cannot_be_reviewed(): void
    {
        $reviewer = User::factory()->create();
        $event = Event::factory()->create([
            'starts_at' => now()->subHour(),
            'ends_at' => now()->addHour(),
        ]);

        $this->actingAs($reviewer)
            ->post(route('ratings.store', ['event', $event->id]), ['score' => 4])
            ->assertForbidden();
    }

    public function test_cancelled_event_cannot_be_reviewed(): void
    {
        $reviewer = User::factory()->create();
        $event = $this->pastEvent(['status' => Event::STATUS_CANCELLED]);

        $this->actingAs($reviewer)
            ->post(route('ratings.store', ['event', $event->id]), ['score' => 4])
            ->assertForbidden();
    }

    public function test_event_organizer_cannot_review_their_own_event(): void
    {
        $event = $this->pastEvent();

        $this->actingAs($event->user)
            ->post(route('ratings.store', ['event', $event->id]), ['score' => 4])
            ->assertForbidden();
    }

    public function test_repeated_event_review_updates_the_existing_rating_instead_of_duplicating_it(): void
    {
        $reviewer = User::factory()->create();
        $event = $this->pastEvent();

        $this->actingAs($reviewer)->post(route('ratings.store', ['event', $event->id]), [
            'score' => 2,
            'comment' => 'Correcto.',
        ])->assertRedirect();
        $this->actingAs($reviewer)->post(route('ratings.store', ['event', $event->id]), [
            'score' => 5,
            'comment' => 'Actualizo mi opinión.',
        ])->assertRedirect();

        $this->assertDatabaseCount('ratings', 1);
        $this->assertDatabaseHas('ratings', [
            'rater_id' => $reviewer->id,
            'rateable_type' => $event->getMorphClass(),
            'rateable_id' => $event->id,
            'score' => 5,
            'comment' => 'Actualizo mi opinión.',
        ]);
    }

    public function test_event_detail_shows_the_community_review_summary(): void
    {
        $reviewer = User::factory()->create();
        $event = $this->pastEvent();
        $event->ratings()->create([
            'rater_id' => $reviewer->id,
            'score' => 4,
            'comment' => 'Un recorrido muy agradable.',
            'verification_type' => Rating::VERIFICATION_COMMUNITY,
        ]);

        $this->get(route('events.show', $event))
            ->assertOk()
            ->assertSee('Community Review')
            ->assertSee('4.0')
            ->assertSee('Un recorrido muy agradable.');
    }

    public function test_user_can_edit_and_delete_their_own_rating(): void
    {
        $reviewer = User::factory()->create();
        $event = $this->pastEvent();

        $this->actingAs($reviewer)->post(route('ratings.store', ['event', $event->id]), [
            'score' => 3,
        ])->assertRedirect();
        $rating = Rating::query()->firstOrFail();

        $this->actingAs($reviewer)->patch(route('ratings.update', $rating), [
            'score' => 4,
            'comment' => 'Mejor de lo esperado.',
        ])->assertRedirect();
        $this->assertDatabaseHas('ratings', ['id' => $rating->id, 'score' => 4]);

        $this->actingAs($reviewer)
            ->delete(route('ratings.destroy', $rating))
            ->assertRedirect();

        $this->assertDatabaseMissing('ratings', ['id' => $rating->id]);
    }

    public function test_user_cannot_edit_or_delete_another_users_rating(): void
    {
        $rater = User::factory()->create();
        $otherUser = User::factory()->create();
        $event = $this->pastEvent();
        $rating = $event->ratings()->create([
            'rater_id' => $rater->id,
            'score' => 4,
            'verification_type' => Rating::VERIFICATION_COMMUNITY,
        ]);

        $this->actingAs($otherUser)
            ->patch(route('ratings.update', $rating), ['score' => 1])
            ->assertForbidden();
        $this->actingAs($otherUser)
            ->delete(route('ratings.destroy', $rating))
            ->assertForbidden();

        $this->assertDatabaseHas('ratings', ['id' => $rating->id, 'score' => 4]);
    }

    public function test_user_can_submit_community_reviews_for_parks_and_veterinary_centers(): void
    {
        $reviewer = User::factory()->create();
        $park = Park::query()->create([
            'name' => 'Parc de prova',
            'address' => 'Carrer Major, 1',
            'city' => 'Sabadell',
        ]);
        $center = VeterinaryCenter::query()->create([
            'name' => 'Centre de prova',
            'address' => 'Carrer Major, 2',
            'city' => 'Sabadell',
        ]);

        $this->actingAs($reviewer)->post(route('ratings.store', ['park', $park->id]), ['score' => 4])
            ->assertRedirect();
        $this->actingAs($reviewer)->post(route('ratings.store', ['veterinary_center', $center->id]), ['score' => 5])
            ->assertRedirect();

        $this->assertDatabaseHas('ratings', [
            'rateable_type' => $park->getMorphClass(),
            'rateable_id' => $park->id,
            'verification_type' => Rating::VERIFICATION_COMMUNITY,
        ]);
        $this->assertDatabaseHas('ratings', [
            'rateable_type' => $center->getMorphClass(),
            'rateable_id' => $center->id,
            'verification_type' => Rating::VERIFICATION_COMMUNITY,
        ]);
    }

    public function test_users_can_review_each_other_only_after_a_fully_confirmed_adoption(): void
    {
        $owner = User::factory()->create();
        $adopter = User::factory()->create();
        $dog = AdoptionDog::factory()->create([
            'user_id' => $owner->id,
            'status' => 'adopted',
        ]);
        $adoptionRequest = AdoptionRequest::factory()->create([
            'user_id' => $adopter->id,
            'adoption_dog_id' => $dog->id,
            'status' => AdoptionRequest::STATUS_COMPLETED,
            'owner_confirmed_at' => now()->subDay(),
            'applicant_confirmed_at' => now()->subDay(),
            'completed_at' => now()->subDay(),
        ]);

        $this->actingAs($adopter)
            ->post(route('ratings.store', ['user', $owner->id]), ['score' => 5])
            ->assertRedirect();

        $this->assertDatabaseHas('ratings', [
            'rater_id' => $adopter->id,
            'rateable_type' => $owner->getMorphClass(),
            'rateable_id' => $owner->id,
            'verification_type' => Rating::VERIFICATION_COMPLETED_ADOPTION,
        ]);

        $this->actingAs($owner)
            ->post(route('ratings.store', ['user', $adopter->id]), ['score' => 4])
            ->assertRedirect();

        $this->assertDatabaseCount('ratings', 2);
        $this->assertTrue($adoptionRequest->refresh()->completed_at !== null);
    }

    public function test_users_cannot_review_themselves_or_unrelated_users(): void
    {
        $reviewer = User::factory()->create();
        $unrelatedUser = User::factory()->create();

        $this->actingAs($reviewer)
            ->post(route('ratings.store', ['user', $reviewer->id]), ['score' => 5])
            ->assertForbidden();
        $this->actingAs($reviewer)
            ->post(route('ratings.store', ['user', $unrelatedUser->id]), ['score' => 5])
            ->assertForbidden();

        $this->assertDatabaseCount('ratings', 0);
    }

    public function test_one_adoption_confirmation_is_not_enough_to_review_the_other_user(): void
    {
        $owner = User::factory()->create();
        $adopter = User::factory()->create();
        $dog = AdoptionDog::factory()->create([
            'user_id' => $owner->id,
            'status' => 'reserved',
        ]);
        AdoptionRequest::factory()->accepted()->create([
            'user_id' => $adopter->id,
            'adoption_dog_id' => $dog->id,
            'owner_confirmed_at' => now(),
        ]);

        $this->actingAs($adopter)
            ->post(route('ratings.store', ['user', $owner->id]), ['score' => 5])
            ->assertForbidden();

        $this->assertDatabaseCount('ratings', 0);
    }

    private function pastEvent(array $overrides = []): Event
    {
        $start = now()->subDays(2);

        return Event::factory()->create([
            'starts_at' => $start,
            'ends_at' => $start->copy()->addHours(2),
            ...$overrides,
        ]);
    }
}

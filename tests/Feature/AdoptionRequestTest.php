<?php

namespace Tests\Feature;

use App\Models\AdoptionDog;
use App\Models\AdoptionRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdoptionRequestTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_send_valid_request(): void
    {
        $owner = User::factory()->create();
        $applicant = User::factory()->create();
        $dog = AdoptionDog::factory()->create(['user_id' => $owner->id, 'status' => 'available']);

        $response = $this->actingAs($applicant)->post(route('adoption-requests.store', $dog), [
            'message' => 'Puedo cuidar bien del perro.',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('adoption_requests', [
            'user_id' => $applicant->id,
            'adoption_dog_id' => $dog->id,
            'status' => AdoptionRequest::STATUS_PENDING,
            'message' => 'Puedo cuidar bien del perro.',
        ]);
    }

    public function test_guest_cannot_send_request(): void
    {
        $dog = AdoptionDog::factory()->create(['status' => 'available']);

        $this->post(route('adoption-requests.store', $dog))
            ->assertRedirect(route('login'));

        $this->assertDatabaseCount('adoption_requests', 0);
    }

    public function test_owner_cannot_request_own_dog(): void
    {
        $owner = User::factory()->create();
        $dog = AdoptionDog::factory()->create(['user_id' => $owner->id, 'status' => 'available']);

        $this->actingAs($owner)
            ->from(route('adoption-dogs.show', $dog))
            ->post(route('adoption-requests.store', $dog))
            ->assertRedirect(route('adoption-dogs.show', $dog))
            ->assertSessionHasErrors('adoption');

        $this->assertDatabaseCount('adoption_requests', 0);
    }

    public function test_adopted_dog_cannot_receive_request(): void
    {
        $dog = AdoptionDog::factory()->create(['status' => 'adopted']);

        $this->actingAs(User::factory()->create())
            ->post(route('adoption-requests.store', $dog))
            ->assertSessionHasErrors('adoption');

        $this->assertDatabaseCount('adoption_requests', 0);
    }

    public function test_duplicate_request_is_blocked(): void
    {
        $owner = User::factory()->create();
        $applicant = User::factory()->create();
        $dog = AdoptionDog::factory()->create(['user_id' => $owner->id, 'status' => 'available']);

        AdoptionRequest::factory()->create([
            'user_id' => $applicant->id,
            'adoption_dog_id' => $dog->id,
        ]);

        $this->actingAs($applicant)
            ->post(route('adoption-requests.store', $dog))
            ->assertSessionHasErrors('adoption');

        $this->assertDatabaseCount('adoption_requests', 1);
    }

    public function test_user_only_sees_their_sent_requests(): void
    {
        $owner = User::factory()->create();
        $applicant = User::factory()->create();
        $other = User::factory()->create();
        $dog = AdoptionDog::factory()->create(['user_id' => $owner->id, 'status' => 'available']);

        $own = AdoptionRequest::factory()->create([
            'user_id' => $applicant->id,
            'adoption_dog_id' => $dog->id,
            'message' => 'Solicitud privada propia',
        ]);
        AdoptionRequest::factory()->create([
            'user_id' => $other->id,
            'adoption_dog_id' => $dog->id,
            'message' => 'Solicitud privada ajena',
        ]);

        $response = $this->actingAs($applicant)->get(route('adoption-requests.sent'));

        $response->assertOk();
        $response->assertSee('Solicitud privada propia');
        $response->assertDontSee('Solicitud privada ajena');
        $this->assertTrue($own->exists);
    }

    public function test_owner_sees_received_requests_for_their_dogs(): void
    {
        $owner = User::factory()->create();
        $applicant = User::factory()->create();
        $dog = AdoptionDog::factory()->create(['user_id' => $owner->id, 'status' => 'available']);
        AdoptionRequest::factory()->create([
            'user_id' => $applicant->id,
            'adoption_dog_id' => $dog->id,
            'message' => 'Me gustaría adoptar',
        ]);

        $this->actingAs($owner)
            ->get(route('adoption-requests.received'))
            ->assertOk()
            ->assertSee('Me gustaría adoptar')
            ->assertSee($applicant->name);
    }

    public function test_other_user_cannot_see_private_received_requests(): void
    {
        $owner = User::factory()->create();
        $applicant = User::factory()->create();
        $other = User::factory()->create();
        $dog = AdoptionDog::factory()->create(['user_id' => $owner->id, 'status' => 'available']);
        AdoptionRequest::factory()->create([
            'user_id' => $applicant->id,
            'adoption_dog_id' => $dog->id,
            'message' => 'Contenido privado',
        ]);

        $this->actingAs($other)
            ->get(route('adoption-requests.received'))
            ->assertOk()
            ->assertDontSee('Contenido privado');
    }

    public function test_only_owner_can_accept_request(): void
    {
        $owner = User::factory()->create();
        $applicant = User::factory()->create();
        $other = User::factory()->create();
        $dog = AdoptionDog::factory()->create(['user_id' => $owner->id, 'status' => 'available']);
        $request = AdoptionRequest::factory()->create([
            'user_id' => $applicant->id,
            'adoption_dog_id' => $dog->id,
        ]);

        $this->actingAs($other)
            ->post(route('adoption-requests.accept', $request))
            ->assertForbidden();

        $this->assertDatabaseHas('adoption_requests', ['id' => $request->id, 'status' => AdoptionRequest::STATUS_PENDING]);
    }

    public function test_owner_accepts_request_updates_request_and_dog(): void
    {
        $owner = User::factory()->create();
        $applicant = User::factory()->create();
        $dog = AdoptionDog::factory()->create(['user_id' => $owner->id, 'status' => 'available']);
        $request = AdoptionRequest::factory()->create([
            'user_id' => $applicant->id,
            'adoption_dog_id' => $dog->id,
            'status' => AdoptionRequest::STATUS_PENDING,
        ]);

        $this->actingAs($owner)
            ->post(route('adoption-requests.accept', $request))
            ->assertRedirect();

        $this->assertDatabaseHas('adoption_requests', ['id' => $request->id, 'status' => AdoptionRequest::STATUS_ACCEPTED]);
        $this->assertDatabaseHas('adoption_dogs', ['id' => $dog->id, 'status' => 'reserved']);
    }

    public function test_multiple_requests_cannot_be_accepted_for_same_dog(): void
    {
        $owner = User::factory()->create();
        $dog = AdoptionDog::factory()->create(['user_id' => $owner->id, 'status' => 'available']);
        $first = AdoptionRequest::factory()->create(['adoption_dog_id' => $dog->id, 'status' => AdoptionRequest::STATUS_PENDING]);
        $second = AdoptionRequest::factory()->create(['adoption_dog_id' => $dog->id, 'status' => AdoptionRequest::STATUS_PENDING]);

        $this->actingAs($owner)->post(route('adoption-requests.accept', $first))->assertRedirect();
        $this->actingAs($owner)->post(route('adoption-requests.accept', $second))->assertStatus(422);

        $this->assertDatabaseHas('adoption_requests', ['id' => $second->id, 'status' => AdoptionRequest::STATUS_REJECTED]);
        $this->assertDatabaseHas('adoption_dogs', ['id' => $dog->id, 'status' => 'reserved']);
    }

    public function test_owner_can_reject_request(): void
    {
        $owner = User::factory()->create();
        $dog = AdoptionDog::factory()->create(['user_id' => $owner->id, 'status' => 'available']);
        $request = AdoptionRequest::factory()->create(['adoption_dog_id' => $dog->id, 'status' => AdoptionRequest::STATUS_PENDING]);

        $this->actingAs($owner)
            ->post(route('adoption-requests.reject', $request))
            ->assertRedirect();

        $this->assertDatabaseHas('adoption_requests', ['id' => $request->id, 'status' => AdoptionRequest::STATUS_REJECTED]);
        $this->assertDatabaseHas('adoption_dogs', ['id' => $dog->id, 'status' => 'available']);
    }

    public function test_other_user_cannot_reject_request(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $dog = AdoptionDog::factory()->create(['user_id' => $owner->id, 'status' => 'available']);
        $request = AdoptionRequest::factory()->create(['adoption_dog_id' => $dog->id, 'status' => AdoptionRequest::STATUS_PENDING]);

        $this->actingAs($other)
            ->post(route('adoption-requests.reject', $request))
            ->assertForbidden();

        $this->assertDatabaseHas('adoption_requests', ['id' => $request->id, 'status' => AdoptionRequest::STATUS_PENDING]);
    }

    public function test_rejected_request_keeps_dog_available(): void
    {
        $owner = User::factory()->create();
        $dog = AdoptionDog::factory()->create(['user_id' => $owner->id, 'status' => 'available']);
        $request = AdoptionRequest::factory()->create(['adoption_dog_id' => $dog->id]);

        $this->actingAs($owner)->post(route('adoption-requests.reject', $request));

        $this->assertDatabaseHas('adoption_dogs', ['id' => $dog->id, 'status' => 'available']);
        $this->assertDatabaseHas('adoption_requests', ['id' => $request->id, 'status' => AdoptionRequest::STATUS_REJECTED]);
    }

    public function test_adoption_is_completed_only_after_both_parties_confirm(): void
    {
        $owner = User::factory()->create();
        $applicant = User::factory()->create();
        $dog = AdoptionDog::factory()->create(['user_id' => $owner->id, 'status' => 'available']);
        $request = AdoptionRequest::factory()->create([
            'user_id' => $applicant->id,
            'adoption_dog_id' => $dog->id,
            'status' => AdoptionRequest::STATUS_PENDING,
        ]);

        $this->actingAs($owner)->post(route('adoption-requests.accept', $request))->assertRedirect();
        $this->assertDatabaseHas('adoption_dogs', ['id' => $dog->id, 'status' => 'reserved']);

        $this->actingAs($owner)
            ->post(route('adoption-requests.confirm-completion', $request))
            ->assertRedirect();
        $request->refresh();
        $this->assertSame(AdoptionRequest::STATUS_ACCEPTED, $request->status);
        $this->assertNotNull($request->owner_confirmed_at);
        $this->assertNull($request->applicant_confirmed_at);
        $this->assertNull($request->completed_at);
        $this->assertDatabaseHas('adoption_dogs', ['id' => $dog->id, 'status' => 'reserved']);

        $this->actingAs($applicant)
            ->post(route('adoption-requests.confirm-completion', $request))
            ->assertRedirect();

        $this->assertDatabaseHas('adoption_requests', [
            'id' => $request->id,
            'status' => AdoptionRequest::STATUS_COMPLETED,
        ]);
        $this->assertDatabaseHas('adoption_dogs', ['id' => $dog->id, 'status' => 'adopted']);
        $this->assertNotNull($request->refresh()->completed_at);
    }

    public function test_unrelated_user_cannot_confirm_adoption_completion(): void
    {
        $owner = User::factory()->create();
        $applicant = User::factory()->create();
        $other = User::factory()->create();
        $dog = AdoptionDog::factory()->create(['user_id' => $owner->id, 'status' => 'reserved']);
        $request = AdoptionRequest::factory()->accepted()->create([
            'user_id' => $applicant->id,
            'adoption_dog_id' => $dog->id,
        ]);

        $this->actingAs($other)
            ->post(route('adoption-requests.confirm-completion', $request))
            ->assertForbidden();

        $this->assertDatabaseHas('adoption_requests', [
            'id' => $request->id,
            'status' => AdoptionRequest::STATUS_ACCEPTED,
            'completed_at' => null,
        ]);
    }

    public function test_adoption_listing_status_cannot_be_changed_directly(): void
    {
        $owner = User::factory()->create();
        $dog = AdoptionDog::factory()->create(['user_id' => $owner->id, 'status' => 'available']);

        $this->actingAs($owner)
            ->put(route('adoption-dogs.update', $dog), [
                'name' => $dog->name,
                'sex' => $dog->sex,
                'status' => 'adopted',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('adoption_dogs', ['id' => $dog->id, 'status' => 'available']);
    }
}

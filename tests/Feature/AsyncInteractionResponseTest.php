<?php

namespace Tests\Feature;

use App\Models\AdoptionDog;
use App\Models\Dog;
use App\Models\Event;
use App\Models\Park;
use App\Models\Rating;
use App\Models\User;
use App\Models\VeterinaryCenter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AsyncInteractionResponseTest extends TestCase
{
    use RefreshDatabase;

    public function test_like_json_response_returns_the_persisted_state_and_count(): void
    {
        $user = User::factory()->create();
        $park = $this->park();

        $this->actingAs($user)
            ->postJson(route('likes.toggle', ['park', $park->id]))
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.liked', true)
            ->assertJsonPath('data.like_count', 1);

        $this->assertDatabaseHas('likes', [
            'user_id' => $user->id,
            'likeable_type' => $park->getMorphClass(),
            'likeable_id' => $park->id,
        ]);

        $this->actingAs($user)
            ->postJson(route('likes.toggle', ['park', $park->id]))
            ->assertOk()
            ->assertJsonPath('data.liked', false)
            ->assertJsonPath('data.like_count', 0);

        $this->assertDatabaseCount('likes', 0);
    }

    public function test_favorite_json_response_returns_the_persisted_state_and_total(): void
    {
        $user = User::factory()->create();
        $park = $this->park();

        $this->actingAs($user)
            ->postJson(route('favorites.toggle', ['park', $park->id]))
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.favorited', true)
            ->assertJsonPath('data.favorite_count', 1)
            ->assertJsonPath('data.favorites_total', 1);

        $this->assertDatabaseHas('favorites', [
            'user_id' => $user->id,
            'favoritable_type' => $park->getMorphClass(),
            'favoritable_id' => $park->id,
        ]);
    }

    public function test_comment_json_response_renders_escaped_html_and_validation_errors(): void
    {
        $user = User::factory()->create();
        $park = $this->park();
        $unsafeComment = '<script>alert(1)</script>';

        $this->actingAs($user)
            ->postJson(route('comments.store', ['park', $park->id]), ['body' => $unsafeComment])
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.comment_count', 1)
            ->assertJsonPath('data.comment_html', fn (string $html): bool => str_contains($html, '&lt;script&gt;')
                && ! str_contains($html, '<script>'));

        $this->assertDatabaseHas('comments', ['body' => $unsafeComment]);

        $this->actingAs($user)
            ->postJson(route('comments.store', ['park', $park->id]), ['body' => str_repeat('a', 1001)])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('body');

        $this->assertDatabaseCount('comments', 1);
    }

    public function test_comment_json_delete_preserves_authorization_and_updates_count(): void
    {
        $author = User::factory()->create();
        $otherUser = User::factory()->create();
        $park = $this->park();
        $comment = $park->comments()->create([
            'user_id' => $author->id,
            'body' => 'Comentario de prueba.',
        ]);

        $this->actingAs($otherUser)
            ->deleteJson(route('comments.destroy', $comment))
            ->assertForbidden();

        $this->assertDatabaseHas('comments', ['id' => $comment->id]);

        $this->actingAs($author)
            ->deleteJson(route('comments.destroy', $comment))
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.comment_count', 0);

        $this->assertDatabaseMissing('comments', ['id' => $comment->id]);
    }

    public function test_rating_json_create_update_and_delete_return_updated_aggregates(): void
    {
        $reviewer = User::factory()->create();
        $park = $this->park();

        $this->actingAs($reviewer)
            ->postJson(route('ratings.store', ['park', $park->id]), [
                'score' => 4,
                'comment' => 'Zona muy agradable.',
            ])
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.rating.score', 4)
            ->assertJsonPath('data.rating.verification_type', Rating::VERIFICATION_COMMUNITY)
            ->assertJsonPath('data.average', 4)
            ->assertJsonPath('data.rating_count', 1);

        $rating = Rating::query()->firstOrFail();
        $this->actingAs($reviewer)
            ->patchJson(route('ratings.update', $rating), [
                'score' => 2,
                'comment' => 'Actualizo la valoración.',
            ])
            ->assertOk()
            ->assertJsonPath('data.rating.score', 2)
            ->assertJsonPath('data.average', 2)
            ->assertJsonPath('data.rating_count', 1);

        $this->assertDatabaseHas('ratings', [
            'id' => $rating->id,
            'score' => 2,
            'verification_type' => Rating::VERIFICATION_COMMUNITY,
        ]);

        $this->actingAs($reviewer)
            ->deleteJson(route('ratings.destroy', $rating))
            ->assertOk()
            ->assertJsonPath('data.rating', null)
            ->assertJsonPath('data.deleted_rating_id', $rating->id)
            ->assertJsonPath('data.average', null)
            ->assertJsonPath('data.rating_count', 0);

        $this->assertDatabaseMissing('ratings', ['id' => $rating->id]);
    }

    public function test_rating_json_response_escapes_review_html_and_persists_original_comment(): void
    {
        $reviewer = User::factory()->create();
        $park = $this->park();
        $unsafeComment = '<script>alert(1)</script>';

        $this->actingAs($reviewer)
            ->postJson(route('ratings.store', ['park', $park->id]), [
                'score' => 5,
                'comment' => $unsafeComment,
            ])
            ->assertOk()
            ->assertJsonPath('data.rating.review_html', fn (string $html): bool => str_contains($html, '&lt;script&gt;')
                && ! str_contains($html, '<script>'));

        $this->assertDatabaseHas('ratings', [
            'rater_id' => $reviewer->id,
            'rateable_type' => $park->getMorphClass(),
            'rateable_id' => $park->id,
            'score' => 5,
            'comment' => $unsafeComment,
        ]);
    }

    public function test_ajax_routes_return_json_authentication_errors_and_html_requests_keep_redirects(): void
    {
        $park = $this->park();

        $this->postJson(route('likes.toggle', ['park', $park->id]))
            ->assertUnauthorized();

        $this->actingAs(User::factory()->create())
            ->post(route('likes.toggle', ['park', $park->id]))
            ->assertRedirect();

        $this->assertDatabaseCount('likes', 1);

        $this->actingAs(User::factory()->create())
            ->post(route('favorites.toggle', ['park', $park->id]))
            ->assertRedirect();

        $this->assertDatabaseCount('favorites', 1);
    }

    public function test_rating_json_validation_errors_do_not_create_a_rating(): void
    {
        $user = User::factory()->create();
        $park = $this->park();

        $this->actingAs($user)
            ->postJson(route('ratings.store', ['park', $park->id]), ['score' => 6])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('score');

        $this->assertDatabaseCount('ratings', 0);
    }

    public function test_rating_json_validation_rejects_score_below_one_without_creating_a_rating(): void
    {
        $user = User::factory()->create();
        $park = $this->park();

        $this->actingAs($user)
            ->postJson(route('ratings.store', ['park', $park->id]), ['score' => 0])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('score');

        $this->assertDatabaseCount('ratings', 0);
    }

    public function test_rating_json_validation_rejects_comments_over_2000_characters_without_creating_a_rating(): void
    {
        $user = User::factory()->create();
        $park = $this->park();

        $this->actingAs($user)
            ->postJson(route('ratings.store', ['park', $park->id]), [
                'score' => 5,
                'comment' => str_repeat('a', 2001),
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('comment');

        $this->assertDatabaseCount('ratings', 0);
    }

    public function test_supported_polymorphic_models_accept_like_and_favorite(): void
    {
        $user = User::factory()->create();
        $models = [
            Dog::factory()->create(),
            AdoptionDog::factory()->create(),
            Event::factory()->create(),
            $this->park(),
            VeterinaryCenter::query()->create([
                'name' => 'Centro compatible',
                'address' => 'Carrer Major, 2',
                'city' => 'Sabadell',
            ]),
        ];

        foreach ($models as $model) {
            $type = $model->getMorphClass();

            $this->actingAs($user)
                ->postJson(route('likes.toggle', [$type, $model->id]))
                ->assertOk()
                ->assertJsonPath('data.liked', true);

            $this->actingAs($user)
                ->postJson(route('favorites.toggle', [$type, $model->id]))
                ->assertOk()
                ->assertJsonPath('data.favorited', true);
        }

        $this->assertDatabaseCount('likes', 5);
        $this->assertDatabaseCount('favorites', 5);
    }

    private function park(): Park
    {
        return Park::query()->create([
            'name' => 'Parc de prova',
            'address' => 'Carrer Major, 1',
            'city' => 'Sabadell',
        ]);
    }
}

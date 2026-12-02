<?php

namespace Tests\Feature;

use App\Models\AdoptionDog;
use App\Models\Dog;
use App\Models\Event;
use App\Models\Park;
use App\Models\User;
use App\Models\VeterinaryCenter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Tests\TestCase;

class ImageLifecycleTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_photo_upload_stores_a_relative_path_and_renders_its_public_url(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $response = $this->actingAs($user)->put(route('profile.update'), [
            'name' => $user->name,
            'email' => $user->email,
            'photo' => $this->fakePng('profile photo.png'),
        ]);

        $user->refresh();

        $response->assertRedirect();
        $this->assertPublicImage($user->photo, 'users', $user->photo_url);
        $this->get(route('users.show', $user))
            ->assertOk()
            ->assertSee($user->photo_url);
    }

    public function test_dog_photo_upload_stores_and_renders_the_public_image(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('dogs.store'), [
            'name' => 'Nala',
            'sex' => Dog::SEX_FEMALE,
            'photos' => [$this->fakePng('dog portrait.png')],
        ]);

        $dog = Dog::query()->where('user_id', $user->id)->firstOrFail();
        $imageUrl = $dog->photo_urls[0];

        $response->assertRedirect(route('dogs.index'));
        $this->assertPublicImage($dog->photos[0], 'dogs', $imageUrl);
        $this->actingAs($user)->get(route('dogs.show', $dog))
            ->assertOk()
            ->assertSee($imageUrl);
    }

    public function test_adoption_dog_photo_upload_stores_and_renders_the_public_image(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('adoption-dogs.store'), [
            'name' => 'Luna',
            'sex' => 'female',
            'photos' => [$this->fakePng('adoption dog.png')],
        ]);

        $dog = AdoptionDog::query()->where('user_id', $user->id)->firstOrFail();
        $imageUrl = $dog->photo_urls[0];

        $response->assertRedirect(route('adoption-dogs.show', $dog));
        $this->assertPublicImage($dog->photos[0], 'adoptions', $imageUrl);
        $this->get(route('adoption-dogs.show', $dog))
            ->assertOk()
            ->assertSee($imageUrl);
    }

    public function test_event_image_upload_stores_and_renders_the_public_image(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('events.store'), [
            'title' => 'Paseo canino',
            'starts_at' => now()->addDay()->toDateTimeString(),
            'image' => $this->fakePng('event poster.png'),
        ]);

        $event = Event::query()->where('user_id', $user->id)->firstOrFail();

        $response->assertRedirect(route('events.show', $event));
        $this->assertPublicImage($event->image, 'events', $event->image_url);
        $this->get(route('events.show', $event))
            ->assertOk()
            ->assertSee($event->image_url);
    }

    public function test_park_image_upload_stores_and_renders_the_public_image(): void
    {
        Storage::fake('public');
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->post(route('admin.parks.store'), [
            'name' => 'Parque Central',
            'address' => 'Calle Mayor, 1',
            'city' => 'Sabadell',
            'image' => $this->fakePng('park photo.png'),
        ]);

        $park = Park::query()->where('name', 'Parque Central')->firstOrFail();

        $response->assertRedirect(route('parks.show', $park));
        $this->assertPublicImage($park->image, 'parks', $park->image_url);
        $this->get(route('parks.show', $park))
            ->assertOk()
            ->assertSee($park->image_url);
    }

    public function test_veterinary_center_image_upload_stores_and_renders_the_public_image(): void
    {
        Storage::fake('public');
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->post(route('admin.veterinary-centers.store'), [
            'name' => 'Clínica del Parque',
            'address' => 'Calle Mayor, 2',
            'city' => 'Sabadell',
            'image' => $this->fakePng('clinic photo.png'),
        ]);

        $center = VeterinaryCenter::query()->where('name', 'Clínica del Parque')->firstOrFail();

        $response->assertRedirect(route('veterinary-centers.show', $center));
        $this->assertPublicImage($center->image, 'veterinary-centers', $center->image_url);
        $this->get(route('veterinary-centers.show', $center))
            ->assertOk()
            ->assertSee($center->image_url);
    }

    public function test_replacing_an_event_image_keeps_the_new_file_and_removes_the_old_one(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();
        $oldPath = 'events/previous-image.jpg';
        Storage::disk('public')->put($oldPath, 'previous image');
        $event = Event::factory()->for($user)->create([
            'image' => $oldPath,
            'starts_at' => now()->addDay(),
            'ends_at' => null,
        ]);

        $response = $this->actingAs($user)->put(route('events.update', $event), [
            'title' => $event->title,
            'starts_at' => $event->starts_at->toDateTimeString(),
            'image' => $this->fakePng('replacement image.png'),
        ]);

        $event->refresh();

        $response->assertRedirect(route('events.show', $event));
        Storage::disk('public')->assertMissing($oldPath);
        $this->assertNotSame($oldPath, $event->image);
        $this->assertPublicImage($event->image, 'events', $event->image_url);
    }

    public function test_invalid_image_extension_is_rejected_without_storing_a_file(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $this->actingAs($user)->put(route('profile.update'), [
            'name' => $user->name,
            'email' => $user->email,
            'photo' => $this->fakePng('profile.php'),
        ])->assertSessionHasErrors('photo');

        $this->assertNull($user->fresh()->photo);
        Storage::disk('public')->assertEmpty();
    }

    public function test_oversized_profile_image_is_rejected_without_storing_a_file(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $this->actingAs($user)->put(route('profile.update'), [
            'name' => $user->name,
            'email' => $user->email,
            'photo' => $this->fakePng('large-photo.png', 2 * 1024 * 1024 + 1),
        ])->assertSessionHasErrors('photo');

        $this->assertNull($user->fresh()->photo);
        Storage::disk('public')->assertEmpty();
    }

    public function test_missing_and_unavailable_images_render_contextual_fallbacks(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();
        $dog = Dog::factory()->for($user)->create(['photos' => ['dogs/missing.jpg']]);
        $event = Event::factory()->create(['image' => null]);

        $this->actingAs($user)->get(route('dogs.show', $dog))
            ->assertOk()
            ->assertSee($dog->photo_urls[0])
            ->assertSee(asset('images/fallbacks/dog.svg'))
            ->assertSee('onerror=');

        $this->get(route('events.show', $event))
            ->assertOk()
            ->assertSee(asset('images/fallbacks/event.svg'));
    }

    public function test_existing_relative_image_paths_generate_a_single_storage_prefix(): void
    {
        $user = User::factory()->create(['photo' => 'users/existing-photo.jpg']);

        $this->assertSame('/storage/users/existing-photo.jpg', parse_url($user->photo_url, PHP_URL_PATH));
    }

    private function assertPublicImage(?string $path, string $directory, ?string $url): void
    {
        $this->assertNotNull($path);
        $this->assertNotNull($url);
        $this->assertStringStartsWith($directory.'/', $path);
        $this->assertSame('/storage/'.$path, parse_url($url, PHP_URL_PATH));
        Storage::disk('public')->assertExists($path);
    }

    private function fakePng(string $filename, ?int $size = null): UploadedFile
    {
        $content = base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/lY8AAAAASUVORK5CYII=',
            true,
        );

        if ($content === false) {
            throw new RuntimeException('Unable to decode the PNG test fixture.');
        }

        if ($size !== null) {
            $content .= str_repeat('a', max(0, $size - strlen($content)));
        }

        return UploadedFile::fake()->createWithContent($filename, $content);
    }
}

<?php

namespace Tests\Feature;

use App\Models\AdoptionDog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NavigationMenuTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_navigation_shows_public_pages_and_authentication_links(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertSee('>Inicio</a>', false)
            ->assertSee(route('adoption-dogs.index'), false)
            ->assertSee(route('events.index'), false)
            ->assertSee(route('parks.index'), false)
            ->assertSee(route('veterinary-centers.index'), false)
            ->assertSee(route('map.index'), false)
            ->assertSee(route('login'), false)
            ->assertSee(route('register'), false)
            ->assertDontSee('Mi PawCare')
            ->assertDontSee('Administración');
    }

    public function test_regular_user_sees_personal_links_without_administration_or_received_requests(): void
    {
        $user = User::factory()->create(['name' => 'Ada Lovelace']);

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertOk()
            ->assertSee('Mi PawCare')
            ->assertSee(route('dashboard'), false)
            ->assertSee(route('dogs.index'), false)
            ->assertSee(route('adoption-requests.sent'), false)
            ->assertSee(route('favorites.index'), false)
            ->assertSee('Solicitudes enviadas')
            ->assertDontSee('Administración')
            ->assertDontSee(route('admin.users.index'), false)
            ->assertSee('Mi perfil público')
            ->assertSee('Editar perfil')
            ->assertSee('Cerrar sesión');

        $html = $response->getContent();
        $this->assertSame(
            1,
            preg_match('/<details class="nav-dropdown nav-member-menu">.*?<\/details>/s', $html, $memberMenu),
        );
        $this->assertStringNotContainsString('Solicitudes recibidas', $memberMenu[0]);
        $this->assertSame(
            1,
            preg_match('/<details class="nav-account">\s*<summary[^>]*>(.*?)<\/summary>/s', $html, $summary),
        );
        $this->assertStringContainsString('bi-person-circle', $summary[1]);
        $this->assertStringNotContainsString($user->name, $summary[1]);
        $this->assertStringContainsString('<span class="account-menu-name">'.$user->name.'</span>', $html);
        $this->assertStringContainsString('<form method="POST" action="'.route('logout').'">', $html);
        $response->assertSee('name="_token"', false);

        $this->actingAs($user)->get(route('admin.users.index'))->assertForbidden();
    }

    public function test_user_with_adoption_listings_sees_received_requests_link(): void
    {
        $user = User::factory()->create();
        AdoptionDog::factory()->for($user)->create();

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertOk()
            ->assertSee(route('adoption-requests.received'), false);

        $this->assertSame(
            1,
            preg_match('/<details class="nav-dropdown nav-member-menu">.*?<\/details>/s', $response->getContent(), $memberMenu),
        );
        $this->assertStringContainsString('Solicitudes recibidas', $memberMenu[0]);
    }

    public function test_administrator_sees_management_links_in_administration_menu(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->get(route('dashboard'));

        $response->assertOk();
        $html = $response->getContent();
        $this->assertSame(
            1,
            preg_match('/<details class="nav-dropdown nav-admin-menu">.*?<\/details>/s', $html, $adminMenu),
        );
        $this->assertStringContainsString(route('admin.users.index'), $adminMenu[0]);
        $this->assertStringContainsString(route('parks.index'), $adminMenu[0]);
        $this->assertStringContainsString(route('veterinary-centers.index'), $adminMenu[0]);
    }
}

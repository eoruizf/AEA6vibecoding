<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NavigationMenuTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_navigation_shows_account_details_only_inside_the_dropdown(): void
    {
        $user = User::factory()->create(['name' => 'Ada Lovelace']);

        $response = $this->actingAs($user)->get(route('dashboard'));
        $response->assertOk()
            ->assertSee('>Inicio</a>', false)
            ->assertSee('>Solicitudes</a>', false)
            ->assertSee('>Mis perros</a>', false)
            ->assertSee('>Favoritos</a>', false)
            ->assertSee('Mi perfil público')
            ->assertSee('Editar perfil')
            ->assertSee('Cerrar sesión');

        $html = $response->getContent();
        $this->assertSame(1, preg_match('/<summary[^>]*>.*?<\/summary>/s', $html, $summary));
        $this->assertStringContainsString('bi-person-circle', $summary[0]);
        $this->assertStringNotContainsString($user->name, $summary[0]);
        $this->assertStringContainsString('<span class="account-menu-name">'.$user->name.'</span>', $html);
    }
}

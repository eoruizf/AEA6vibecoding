<?php

namespace Tests\Feature;

use App\Models\Park;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MapPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_map_page_is_public_and_displays_the_filter_controls(): void
    {
        $response = $this->get(route('map.index'));

        $response->assertOk();
        $response->assertSee('Mapa de servicios para tu mascota');
        $response->assertSee('data-filter="all"', false);
        $response->assertSee('data-filter="park"', false);
        $response->assertSee('data-filter="veterinary"', false);
    }

    public function test_map_data_escapes_html_content_before_embedding_it_in_json(): void
    {
        Park::query()->create([
            'name' => 'Parc de prova',
            'address' => 'Carrer Major, 1',
            'city' => 'Sabadell',
            'description' => '</script><img src=x onerror=alert(1)>',
        ]);

        $this->get(route('map.index'))
            ->assertOk()
            ->assertDontSee('</script><img src=x onerror=alert(1)>', false)
            ->assertSee('\u003C/script\u003E\u003Cimg', false);
    }
}

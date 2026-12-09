<?php

namespace Tests\Feature;

use App\Models\AdoptionDog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SearchQuerySecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_sql_injection_search_does_not_return_available_dogs(): void
    {
        $firstDog = AdoptionDog::factory()->create([
            'name' => 'SQLI-Perro-Luna',
            'status' => 'available',
        ]);
        $secondDog = AdoptionDog::factory()->create([
            'name' => 'SQLI-Perro-Roco',
            'status' => 'available',
        ]);

        $this->get(route('adoption-dogs.index', [
            'search' => "' OR 1=1 --",
            'status' => 'all',
        ]))
            ->assertOk()
            ->assertDontSee($firstDog->name)
            ->assertDontSee($secondDog->name);
    }

    public function test_normal_search_returns_only_the_matching_available_dog(): void
    {
        $matchingDog = AdoptionDog::factory()->create([
            'name' => 'BusquedaNormal-Luna',
            'status' => 'available',
        ]);
        $unrelatedDog = AdoptionDog::factory()->create([
            'name' => 'BusquedaNormal-Roco',
            'status' => 'available',
        ]);

        $this->get(route('adoption-dogs.index', [
            'search' => 'BusquedaNormal-Luna',
            'status' => 'available',
        ]))
            ->assertOk()
            ->assertSee($matchingDog->name)
            ->assertDontSee($unrelatedDog->name);
    }
}

<?php

namespace Tests\Feature;

use App\Models\Event;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EventControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_event_lists_classify_in_progress_events_as_upcoming_until_they_end(): void
    {
        $now = now();
        $ongoingEvent = Event::factory()->create([
            'title' => 'Evento todavía en curso',
            'starts_at' => $now->copy()->subHour(),
            'ends_at' => $now->copy()->addHour(),
        ]);
        $finishedEvent = Event::factory()->create([
            'title' => 'Evento ya finalizado',
            'starts_at' => $now->copy()->subDays(2),
            'ends_at' => $now->copy()->subDay(),
        ]);

        $this->get(route('events.index', ['when' => 'past']))
            ->assertOk()
            ->assertSee($finishedEvent->title)
            ->assertDontSee($ongoingEvent->title);

        $this->get(route('events.index', ['when' => 'upcoming']))
            ->assertOk()
            ->assertSee($ongoingEvent->title)
            ->assertDontSee($finishedEvent->title);
    }
}

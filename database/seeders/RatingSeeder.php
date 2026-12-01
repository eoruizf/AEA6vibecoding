<?php

namespace Database\Seeders;

use App\Models\AdoptionRequest;
use App\Models\Event;
use App\Models\Park;
use App\Models\Rating;
use App\Models\User;
use App\Models\VeterinaryCenter;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;

class RatingSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedCommunityReviews(
            Park::query()->where('name', 'Parc caní de les Planes')->firstOrFail(),
            [
                ['email' => 'laia.martinez@example.com', 'score' => 5, 'comment' => 'Zona vallada, limpia y con espacio para que los perros jueguen con tranquilidad.'],
                ['email' => 'marc.vilalta@example.com', 'score' => 4, 'comment' => 'Buen sitio para pasear; sería útil contar con más zonas de sombra.'],
            ]
        );

        $this->seedCommunityReviews(
            VeterinaryCenter::query()->where('name', 'Clínica Veterinària Sabadell Nord')->firstOrFail(),
            [
                ['email' => 'clara.puig@example.com', 'score' => 5, 'comment' => 'Atención amable y explicaciones claras durante la revisión preventiva.'],
                ['email' => 'oriol.soler@example.com', 'score' => 4, 'comment' => 'Buena atención y horarios cómodos para consultas.'],
            ]
        );

        $event = Event::query()->where('title', 'Paseo social por el Parc Central')->firstOrFail();
        $this->seedCommunityReviews($event, [
            ['email' => 'marc.vilalta@example.com', 'score' => 5, 'comment' => 'Un paseo agradable, bien organizado y con un ritmo adecuado para los perros.'],
            ['email' => 'clara.puig@example.com', 'score' => 4, 'comment' => 'Buena oportunidad para socializar; el recorrido fue cómodo y tranquilo.'],
        ]);

        $completedRequest = AdoptionRequest::query()
            ->where('status', AdoptionRequest::STATUS_COMPLETED)
            ->whereHas('adoptionDog', fn ($query) => $query->where('name', 'Toby'))
            ->with('adoptionDog')
            ->firstOrFail();
        $owner = $completedRequest->adoptionDog->user;
        $adopter = $completedRequest->user;

        $this->seedUserReview($owner, $adopter, 5, 'La comunicación fue cercana y la transición de Toby se realizó con mucho cuidado.');
        $this->seedUserReview($adopter, $owner, 5, 'Recibí toda la información necesaria y el propietario se preocupó por su adaptación.');
    }

    /**
     * @param  list<array{email: string, score: int, comment: string}>  $reviews
     */
    private function seedCommunityReviews(Model $rateable, array $reviews): void
    {
        foreach ($reviews as $review) {
            $rater = User::query()->where('email', $review['email'])->firstOrFail();

            $this->updateRating($rateable, $rater, $review['score'], $review['comment'], Rating::VERIFICATION_COMMUNITY);
        }
    }

    private function seedUserReview(User $rater, User $rateable, int $score, string $comment): void
    {
        $this->updateRating($rateable, $rater, $score, $comment, Rating::VERIFICATION_COMPLETED_ADOPTION);
    }

    private function updateRating(Model $rateable, User $rater, int $score, string $comment, string $verificationType): void
    {
        $rateable->ratings()->updateOrCreate(
            ['rater_id' => $rater->id],
            [
                'score' => $score,
                'comment' => $comment,
                'verification_type' => $verificationType,
            ]
        );
    }
}

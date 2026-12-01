<?php

namespace Database\Seeders;

use App\Models\AdoptionDog;
use App\Models\Dog;
use App\Models\Event;
use App\Models\Park;
use App\Models\User;
use App\Models\VeterinaryCenter;
use Illuminate\Database\Seeder;

class InteractionSeeder extends Seeder
{
    public function run(): void
    {
        $users = collect([
            User::where('email', 'user@pawcare.demo')->firstOrFail(),
            User::where('email', 'laia.martinez@example.com')->firstOrFail(),
            User::where('email', 'marc.vilalta@example.com')->firstOrFail(),
        ]);

        $models = collect()
            ->concat(Dog::all())
            ->concat(Park::all())
            ->concat(VeterinaryCenter::all())
            ->concat(Event::all())
            ->concat(AdoptionDog::all());

        foreach ($models as $model) {
            foreach ($users->take(3) as $index => $user) {
                $model->likes()->firstOrCreate(['user_id' => $user->id]);

                if ($index < 2) {
                    $model->favorites()->firstOrCreate(['user_id' => $user->id]);
                }

                $name = $model instanceof Event ? $model->title : $model->name;
                $body = match ($model::class) {
                    Dog::class => "La ficha de {$name} ayuda a conocer su carácter antes de organizar un encuentro.",
                    Park::class => "La ubicación de {$name} será útil para planear el próximo paseo.",
                    VeterinaryCenter::class => "Conviene guardar {$name} como referencia para las revisiones veterinarias.",
                    Event::class => $model->status === 'cancelled'
                        ? "La ficha de {$name} indica que se canceló; conviene revisar si se publica una nueva fecha."
                        : "La actividad «{$name}» parece una buena oportunidad para la comunidad.",
                    AdoptionDog::class => match ($model->status) {
                        'adopted' => "Qué alegría que {$name} ya haya encontrado una familia.",
                        'reserved' => "Seguimos con interés la búsqueda de familia de {$name}.",
                        default => "Ojalá {$name} encuentre un hogar que encaje con sus necesidades.",
                    },
                };

                $model->comments()->firstOrCreate([
                    'user_id' => $user->id,
                    'body' => $body,
                ]);
            }
        }
    }
}

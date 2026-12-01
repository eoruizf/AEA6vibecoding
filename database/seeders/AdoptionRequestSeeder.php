<?php

namespace Database\Seeders;

use App\Models\AdoptionDog;
use App\Models\AdoptionRequest;
use App\Models\User;
use Illuminate\Database\Seeder;

class AdoptionRequestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $otto = AdoptionDog::where('name', 'Otto')->firstOrFail();
        $pipa = AdoptionDog::where('name', 'Pipa')->firstOrFail();
        $simba = AdoptionDog::where('name', 'Simba')->firstOrFail();
        $gala = AdoptionDog::where('name', 'Gala')->firstOrFail();
        $toby = AdoptionDog::where('name', 'Toby')->firstOrFail();
        $bowie = AdoptionDog::where('name', 'Bowie')->firstOrFail();
        $nube = AdoptionDog::where('name', 'Nube')->firstOrFail();

        $laia = User::where('email', 'laia.martinez@example.com')->firstOrFail();
        $marc = User::where('email', 'marc.vilalta@example.com')->firstOrFail();
        $clara = User::where('email', 'clara.puig@example.com')->firstOrFail();
        $nuria = User::where('email', 'nuria.ferrer@example.com')->firstOrFail();
        $jordi = User::where('email', 'jordi.roca@example.com')->firstOrFail();
        $anna = User::where('email', 'anna.costa@example.com')->firstOrFail();

        $requests = [
            ['dog' => $otto, 'user' => $marc, 'status' => 'pending', 'message' => 'Tenemos casa con jardín y experiencia cuidando perros. Podemos recoger a Otto siempre que sea necesario.'],
            ['dog' => $otto, 'user' => $jordi, 'status' => 'pending', 'message' => 'Busco una mascota activa para compartir paseos diarios y actividades al aire libre.'],
            ['dog' => $otto, 'user' => $nuria, 'status' => 'rejected', 'message' => 'Queremos ampliar nuestra familia con un perro sociable.'],
            ['dog' => $pipa, 'user' => $laia, 'status' => 'pending', 'message' => 'Pipa encajaría bien con nuestra dinámica familiar y tenemos otra perra tranquila.'],
            ['dog' => $simba, 'user' => $marc, 'status' => 'pending', 'message' => 'Podemos ofrecerle paseos diarios, compañía y seguimiento veterinario regular.'],
            ['dog' => $gala, 'user' => $marc, 'status' => 'pending', 'message' => 'Me interesa dar acogida a Gala y puedo ofrecerle paseos tranquilos y seguimiento veterinario.'],
            ['dog' => $toby, 'user' => $clara, 'status' => AdoptionRequest::STATUS_COMPLETED, 'message' => 'Estoy preparada para continuar con su cuidado y mantener la rutina que ya conoce.'],
            ['dog' => $bowie, 'user' => $anna, 'status' => 'pending', 'message' => 'Tengo experiencia con perros activos y puedo comprometerme con su educación y ejercicio diario.'],
            ['dog' => $nube, 'user' => $laia, 'status' => 'pending', 'message' => 'Tengo experiencia con Cocker spaniel y puedo ofrecer paseos diarios y cuidados veterinarios.'],
            ['dog' => $nube, 'user' => $anna, 'status' => 'rejected', 'message' => 'Busco un perro tranquilo para compartir mi rutina familiar.'],
        ];

        foreach ($requests as $data) {
            AdoptionRequest::updateOrCreate(
                [
                    'user_id' => $data['user']->id,
                    'adoption_dog_id' => $data['dog']->id,
                ],
                [
                    'status' => $data['status'],
                    'message' => $data['message'],
                    'owner_confirmed_at' => $data['status'] === AdoptionRequest::STATUS_COMPLETED ? now()->subDays(14)->subHours(2) : null,
                    'applicant_confirmed_at' => $data['status'] === AdoptionRequest::STATUS_COMPLETED ? now()->subDays(14) : null,
                    'completed_at' => $data['status'] === AdoptionRequest::STATUS_COMPLETED ? now()->subDays(14) : null,
                ]
            );
        }
    }
}

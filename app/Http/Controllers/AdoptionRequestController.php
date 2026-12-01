<?php

namespace App\Http\Controllers;

use App\Models\AdoptionDog;
use App\Models\AdoptionRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AdoptionRequestController extends Controller
{
    public function store(Request $request, AdoptionDog $adoptionDog): RedirectResponse
    {
        $data = $request->validate([
            'message' => ['nullable', 'string', 'max:2000'],
        ]);

        $user = $request->user();

        if ($adoptionDog->user_id === $user->id) {
            return back()->withErrors(['adoption' => 'No puedes solicitar la adopción de tu propio perro.']);
        }

        DB::transaction(function () use ($user, $adoptionDog, $data): void {
            $adoptionDog = AdoptionDog::query()->lockForUpdate()->findOrFail($adoptionDog->id);

            if ($adoptionDog->status !== 'available') {
                throw ValidationException::withMessages([
                    'adoption' => 'Este perro ya no está disponible para solicitudes de adopción.',
                ]);
            }

            if (AdoptionRequest::whereBelongsTo($user)->where('adoption_dog_id', $adoptionDog->id)->exists()) {
                throw ValidationException::withMessages([
                    'adoption' => 'Ya has enviado una solicitud para este perro.',
                ]);
            }

            AdoptionRequest::create([
                'user_id' => $user->id,
                'adoption_dog_id' => $adoptionDog->id,
                'status' => AdoptionRequest::STATUS_PENDING,
                'message' => $data['message'] ?? null,
            ]);
        });

        return redirect()->route('adoption-dogs.show', $adoptionDog)
            ->with('success', 'Solicitud de adopción enviada correctamente.');
    }

    public function sent(Request $request): View
    {
        $requests = AdoptionRequest::query()
            ->whereBelongsTo($request->user())
            ->with('adoptionDog')
            ->latest()
            ->paginate(12);

        return view('adoption-requests.sent', compact('requests'));
    }

    public function received(Request $request): View
    {
        $requests = AdoptionRequest::query()
            ->with(['user', 'adoptionDog'])
            ->whereHas('adoptionDog', fn ($query) => $query->where('user_id', $request->user()->id))
            ->latest()
            ->paginate(12);

        return view('adoption-requests.received', compact('requests'));
    }

    public function accept(Request $request, AdoptionRequest $adoptionRequest): RedirectResponse
    {
        Gate::authorize('accept', $adoptionRequest);

        DB::transaction(function () use ($adoptionRequest): void {
            $adoptionRequest = AdoptionRequest::query()
                ->with('adoptionDog')
                ->lockForUpdate()
                ->findOrFail($adoptionRequest->id);

            $dog = AdoptionDog::query()->lockForUpdate()->findOrFail($adoptionRequest->adoption_dog_id);

            if ($adoptionRequest->status !== AdoptionRequest::STATUS_PENDING) {
                abort(422, 'Esta solicitud ya fue gestionada.');
            }

            if ($dog->status !== 'available') {
                abort(422, 'El perro ya no está disponible para adoptar.');
            }

            if (AdoptionRequest::where('adoption_dog_id', $dog->id)
                ->where('status', AdoptionRequest::STATUS_ACCEPTED)
                ->exists()) {
                abort(422, 'Ya existe una solicitud aceptada para este perro.');
            }

            $adoptionRequest->update(['status' => AdoptionRequest::STATUS_ACCEPTED]);

            AdoptionRequest::where('adoption_dog_id', $dog->id)
                ->where('id', '!=', $adoptionRequest->id)
                ->where('status', AdoptionRequest::STATUS_PENDING)
                ->update(['status' => AdoptionRequest::STATUS_REJECTED]);

            $dog->update(['status' => 'reserved']);
        });

        return back()->with('success', 'Solicitud aceptada. El perro ha quedado reservado hasta que ambas partes confirmen la adopción.');
    }

    public function reject(Request $request, AdoptionRequest $adoptionRequest): RedirectResponse
    {
        Gate::authorize('reject', $adoptionRequest);

        DB::transaction(function () use ($adoptionRequest): void {
            $adoptionRequest = AdoptionRequest::query()
                ->with('adoptionDog')
                ->lockForUpdate()
                ->findOrFail($adoptionRequest->id);

            if ($adoptionRequest->status !== AdoptionRequest::STATUS_PENDING) {
                abort(422, 'Esta solicitud ya fue gestionada.');
            }

            $adoptionRequest->update(['status' => AdoptionRequest::STATUS_REJECTED]);
        });

        return back()->with('success', 'Solicitud rechazada.');
    }

    public function confirmCompletion(Request $request, AdoptionRequest $adoptionRequest): RedirectResponse
    {
        $completed = DB::transaction(function () use ($request, $adoptionRequest): bool {
            $lockedRequest = AdoptionRequest::query()
                ->lockForUpdate()
                ->findOrFail($adoptionRequest->id);
            $dog = AdoptionDog::query()
                ->lockForUpdate()
                ->findOrFail($lockedRequest->adoption_dog_id);
            $lockedRequest->setRelation('adoptionDog', $dog);

            Gate::authorize('confirmCompletion', $lockedRequest);

            $confirmationField = $dog->user_id === $request->user()->id
                ? 'owner_confirmed_at'
                : 'applicant_confirmed_at';
            $lockedRequest->forceFill([$confirmationField => now()]);

            if ($lockedRequest->owner_confirmed_at !== null && $lockedRequest->applicant_confirmed_at !== null) {
                $lockedRequest->status = AdoptionRequest::STATUS_COMPLETED;
                $lockedRequest->completed_at = now();
                $dog->update(['status' => 'adopted']);
            }

            $lockedRequest->save();

            return $lockedRequest->status === AdoptionRequest::STATUS_COMPLETED;
        });

        return back()->with(
            'success',
            $completed
                ? 'Adopción completada. Ambas partes han confirmado la entrega.'
                : 'Confirmación registrada. La adopción se completará cuando la otra parte confirme.'
        );
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\AdoptionRequest;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();
        $receivedRequests = AdoptionRequest::query()
            ->whereHas('adoptionDog', fn ($query) => $query->where('user_id', $user->id));

        $activity = [
            'dogs' => $user->dogs()->count(),
            'adoptionListings' => $user->adoptionDogs()->count(),
            'sentRequests' => $user->adoptionRequests()->count(),
            'pendingSentRequests' => $user->adoptionRequests()
                ->where('status', AdoptionRequest::STATUS_PENDING)
                ->count(),
            'receivedRequests' => (clone $receivedRequests)->count(),
            'pendingReceivedRequests' => (clone $receivedRequests)
                ->where('status', AdoptionRequest::STATUS_PENDING)
                ->count(),
            'favorites' => $user->favorites()->count(),
        ];

        $recentRequests = $user->adoptionRequests()
            ->with('adoptionDog')
            ->latest()
            ->limit(3)
            ->get();

        return view('dashboard', compact('user', 'activity', 'recentRequests'));
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Park;
use App\Models\VeterinaryCenter;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MapController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request): View
    {
        $parks = Park::query()
            ->orderBy('name')
            ->get(['id', 'name', 'description', 'address', 'city', 'latitude', 'longitude', 'image', 'phone']);

        $veterinaryCenters = VeterinaryCenter::query()
            ->orderBy('name')
            ->get(['id', 'name', 'description', 'address', 'city', 'latitude', 'longitude', 'image', 'phone']);

        $parksData = $parks->map(fn (Park $park): array => [
            'id' => $park->id,
            'name' => $park->name,
            'description' => $park->description,
            'address' => $park->address,
            'city' => $park->city,
            'latitude' => $park->latitude,
            'longitude' => $park->longitude,
            'image_url' => $park->image_url,
            'image_fallback_url' => asset('images/fallbacks/park.svg'),
            'show_url' => $park->show_url,
            'phone' => $park->phone,
        ]);

        $veterinaryCentersData = $veterinaryCenters->map(fn (VeterinaryCenter $center): array => [
            'id' => $center->id,
            'name' => $center->name,
            'description' => $center->description,
            'address' => $center->address,
            'city' => $center->city,
            'latitude' => $center->latitude,
            'longitude' => $center->longitude,
            'image_url' => $center->image_url,
            'image_fallback_url' => asset('images/fallbacks/veterinary.svg'),
            'show_url' => $center->show_url,
            'phone' => $center->phone,
        ]);

        $missingLocations = $parks
            ->concat($veterinaryCenters)
            ->filter(fn (Park|VeterinaryCenter $place): bool => $place->latitude === null || $place->longitude === null)
            ->sortBy('name')
            ->values()
            ->map(fn (Park|VeterinaryCenter $place): array => [
                'name' => $place->name,
                'type' => $place instanceof Park ? 'park' : 'veterinary_center',
            ]);

        return view('map.index', compact('parksData', 'veterinaryCentersData', 'missingLocations'));
    }
}

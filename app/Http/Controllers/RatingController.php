<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Park;
use App\Models\Rating;
use App\Models\User;
use App\Models\VeterinaryCenter;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class RatingController extends Controller
{
    private const RATEABLE_MODELS = [
        'event' => Event::class,
        'park' => Park::class,
        'user' => User::class,
        'veterinary_center' => VeterinaryCenter::class,
    ];

    public function store(Request $request, string $type, int $id): JsonResponse|RedirectResponse
    {
        $rateable = $this->resolveRateable($type, $id);
        $rating = $request->user()->ratingsGiven()
            ->where('rateable_type', $rateable->getMorphClass())
            ->where('rateable_id', $rateable->getKey())
            ->first();
        $isUpdate = $rating !== null;

        if ($rating) {
            Gate::authorize('update', $rating);
        } else {
            Gate::authorize('rate', $rateable);
        }

        $data = $request->validate([
            'score' => ['required', 'integer', 'between:1,5'],
            'comment' => ['nullable', 'string', 'max:2000'],
        ]);

        if ($rating) {
            $rating->update([
                ...$data,
                'verification_type' => Rating::verificationTypeFor($rateable),
            ]);
        } else {
            $rating = $rateable->ratings()->create([
                ...$data,
                'rater_id' => $request->user()->id,
                'verification_type' => Rating::verificationTypeFor($rateable),
            ]);
        }

        if ($request->expectsJson()) {
            return $this->jsonRatingResponse($rating, $rateable, $isUpdate
                ? 'Valoración actualizada.'
                : 'Valoración publicada.');
        }

        return back()->with('success', $isUpdate ? 'Valoración actualizada.' : 'Valoración publicada.');
    }

    public function update(Request $request, Rating $rating): JsonResponse|RedirectResponse
    {
        Gate::authorize('update', $rating);

        $data = $request->validate([
            'score' => ['required', 'integer', 'between:1,5'],
            'comment' => ['nullable', 'string', 'max:2000'],
        ]);

        $rating->update([
            ...$data,
            'verification_type' => Rating::verificationTypeFor($rating->rateable),
        ]);

        if ($request->expectsJson()) {
            return $this->jsonRatingResponse($rating->fresh('rater'), $rating->rateable, 'Valoración actualizada.');
        }

        return back()->with('success', 'Valoración actualizada.');
    }

    public function destroy(Request $request, Rating $rating): JsonResponse|RedirectResponse
    {
        Gate::authorize('delete', $rating);
        $rateable = $rating->rateable;
        $rating->delete();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Valoración eliminada.',
                'data' => [
                    'rating' => null,
                    'deleted_rating_id' => $rating->id,
                    'average' => $rateable->ratings()->avg('score'),
                    'rating_count' => $rateable->ratings()->count(),
                ],
            ]);
        }

        return back()->with('success', 'Valoración eliminada.');
    }

    private function jsonRatingResponse(Rating $rating, Model $rateable, string $message): JsonResponse
    {
        $rating->loadMissing('rater');

        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => [
                'rating' => [
                    'id' => $rating->id,
                    'score' => $rating->score,
                    'comment' => $rating->comment,
                    'verification_type' => $rating->verification_type,
                    'update_url' => route('ratings.update', $rating),
                    'destroy_url' => route('ratings.destroy', $rating),
                    'review_html' => view('components._review', compact('rating'))->render(),
                ],
                'average' => $rateable->ratings()->avg('score'),
                'rating_count' => $rateable->ratings()->count(),
            ],
        ]);
    }

    private function resolveRateable(string $type, int $id): Model
    {
        $model = self::RATEABLE_MODELS[$type] ?? null;
        abort_unless($model, 404);

        return $model::query()->findOrFail($id);
    }
}

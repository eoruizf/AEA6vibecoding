<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ResolvesInteractable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FavoriteController extends Controller
{
    use ResolvesInteractable;

    public function index(Request $request): View
    {
        $favorites = $request->user()->favorites()->with('favoritable')->latest()->get();

        return view('favorites.index', compact('favorites'));
    }

    public function toggle(Request $request, string $type, int $id): JsonResponse|RedirectResponse
    {
        $model = $this->resolveInteractable($type, $id);
        $model->toggleFavorite($request->user());

        if ($request->expectsJson()) {
            $favorited = $model->favorites()->where('user_id', $request->user()->id)->exists();

            return response()->json([
                'success' => true,
                'message' => $favorited ? 'Añadido a favoritos.' : 'Eliminado de favoritos.',
                'data' => [
                    'favorited' => $favorited,
                    'favorite_count' => $model->favorites()->count(),
                    'favorites_total' => $request->user()->favorites()->count(),
                ],
            ]);
        }

        return back();
    }
}

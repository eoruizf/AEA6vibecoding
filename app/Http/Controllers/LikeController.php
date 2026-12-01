<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ResolvesInteractable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LikeController extends Controller
{
    use ResolvesInteractable;

    public function toggle(Request $request, string $type, int $id): JsonResponse|RedirectResponse
    {
        $model = $this->resolveInteractable($type, $id);
        $model->toggleLike($request->user());

        if ($request->expectsJson()) {
            $liked = $model->likes()->where('user_id', $request->user()->id)->exists();

            return response()->json([
                'success' => true,
                'message' => $liked ? 'Me gusta añadido.' : 'Me gusta eliminado.',
                'data' => [
                    'liked' => $liked,
                    'like_count' => $model->likes()->count(),
                ],
            ]);
        }

        return back();
    }
}

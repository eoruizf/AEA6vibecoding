<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ResolvesInteractable;
use App\Models\Comment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CommentController extends Controller
{
    use ResolvesInteractable;

    public function store(Request $request, string $type, int $id): JsonResponse|RedirectResponse
    {
        $data = $request->validate([
            'body' => ['required', 'string', 'max:1000'],
        ]);

        $model = $this->resolveInteractable($type, $id);
        $comment = $model->comments()->create([
            'user_id' => $request->user()->id,
            'body' => $data['body'],
        ]);

        if ($request->expectsJson()) {
            $comment->load('user');

            return response()->json([
                'success' => true,
                'message' => 'Comentario publicado.',
                'data' => [
                    'comment_html' => view('components._comment', compact('comment'))->render(),
                    'comment_count' => $model->comments()->count(),
                ],
            ]);
        }

        return back()->with('success', 'Comentario publicado.')->withFragment('comments');
    }

    public function destroy(Request $request, Comment $comment): JsonResponse|RedirectResponse
    {
        Gate::authorize('delete', $comment);

        $commentable = $comment->commentable;
        $comment->delete();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Comentario eliminado.',
                'data' => [
                    'comment_count' => $commentable->comments()->count(),
                ],
            ]);
        }

        return back()->with('success', 'Comentario eliminado.')->withFragment('comments');
    }
}

<?php
namespace App\Http\Controllers;

use App\Enums\ReactionTypeEnum;
use App\Models\Post;
use App\Services\ReactionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ReactionController extends Controller
{
    public function __construct(protected ReactionService $reactionService) {}

    public function toggle(Request $request, Post $post): JsonResponse
    {
        $data = $request->validate([
            'type' => ['required', Rule::enum(ReactionTypeEnum::class)],
        ]);

        $result = $this->reactionService->react(auth()->user(), $post, $data['type']);

        return response()->json($result);
    }
}
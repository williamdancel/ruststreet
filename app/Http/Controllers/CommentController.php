<?php
namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Post;
use App\Services\CommentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function __construct(protected CommentService $commentService) {}

    public function store(Request $request, Post $post): RedirectResponse
    {
        $data = $request->validate(['content' => 'required|string|max:1000']);
        $this->commentService->addComment(auth()->user(), $post, $data['content']);
        return back()->with('success', 'Comment added.');
    }

    public function update(Request $request, Comment $comment): RedirectResponse
    {
        abort_if(auth()->id() !== $comment->user_id, 403);

        $data = $request->validate(['content' => 'required|string|max:1000']);

        $this->commentService->updateComment($comment, $data['content']);

        return back()->with('success', 'Comment updated.');
    }

    public function destroy(Comment $comment): RedirectResponse
    {
        abort_if(auth()->id() !== $comment->user_id, 403);
        $this->commentService->deleteComment($comment);
        return back()->with('success', 'Comment deleted.');
    }
}
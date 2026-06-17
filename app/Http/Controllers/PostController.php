<?php
namespace App\Http\Controllers;

use App\Enums\PostTypeEnum;
use App\Models\Post;
use App\Services\PostService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class PostController extends Controller
{
    public function __construct(protected PostService $postService) {}

    public function index(): Response
    {
        $feed = $this->postService->getFeed(auth()->user());

        return Inertia::render('Feed/Index', ['posts' => $feed]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'content'  => 'required|string|max:2000',
            'type'     => ['required', Rule::enum(PostTypeEnum::class)],
            'clan_id'  => 'nullable|exists:clans,id',
            'media'    => 'nullable|image|max:5120',
        ]);

        $this->postService->createPost(
            auth()->user(),
            $data,
            $request->file('media'),
        );

        return back()->with('success', 'Post created.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        abort_if(auth()->id() !== $post->user_id, 403);
        $this->postService->deletePost($post);
        return back()->with('success', 'Post deleted.');
    }
}
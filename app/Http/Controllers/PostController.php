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

    public function index(Request $request): Response
    {
        $feed = $this->postService->getFeed(
            user: auth()->user(),
            query: $request->get('q'),
            type: $request->get('type'),
        );

        $authId = auth()->id();
        $feed->getCollection()->transform(function ($post) use ($authId) {
            $post->user_reaction = $authId
                ? $post->reactions->firstWhere('user_id', $authId)
                : null;
            return $post;
        });

        return Inertia::render('feed/Index', [
            'posts' => $feed,
            'query' => $request->get('q'),
            'type'  => $request->get('type'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'content'     => 'required|string|max:2000',
            'type'        => ['required', Rule::enum(PostTypeEnum::class)],
            'visibility'  => ['required', Rule::enum(\App\Enums\PostVisibilityEnum::class)],
            'clan_id'     => 'nullable|exists:clans,id',
            'media'       => 'nullable|file|mimes:jpg,jpeg,png,webp,gif|max:5120',
            'youtube_url' => [
                'nullable',
                'url',
                'regex:/^(https?:\/\/)?(www\.)?(youtube\.com\/watch\?v=|youtu\.be\/)[\w-]{11}/',
            ],
        ], [
            'media.mimes' => 'Only PNG, JPG, JPEG, WEBP, and GIF images are allowed.',
            'media.max'   => 'Image must be under 5MB.',
            'youtube_url.regex' => 'Please enter a valid YouTube video link.',
        ]);

        try {
            $this->postService->createPost(auth()->user(), $data, $request->file('media'));
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Post created.');
    }

    public function update(Request $request, Post $post): RedirectResponse
    {
        abort_if(auth()->id() !== $post->user_id, 403);

        $data = $request->validate([
            'content'     => 'required|string|max:2000',
            'media'       => 'nullable|file|mimes:jpg,jpeg,png,webp,gif|max:5120',
            'youtube_url' => [
                'nullable', 'url',
                'regex:/^(https?:\/\/)?(www\.)?(youtube\.com\/watch\?v=|youtu\.be\/)[\w-]{11}/',
            ],
        ]);

        $this->postService->updatePost($post, $data, $request->file('media'));

        return back()->with('success', 'Post updated.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        abort_if(auth()->id() !== $post->user_id, 403);
        $this->postService->deletePost($post);
        return back()->with('success', 'Post deleted.');
    }
}
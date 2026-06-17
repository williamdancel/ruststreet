<?php
namespace App\Services;

use App\Models\Post;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Storage;

class PostService
{
    public function __construct(
        protected ProfanityService $profanity
    ) {}

    public function getFeed(User $user, int $perPage = 15): LengthAwarePaginator
    {
        $followingIds = $user->following()->pluck('following_id');

        return Post::with(['user.profile', 'clan', 'reactions'])
            ->where(function ($q) use ($user, $followingIds) {
                $q->where('user_id', $user->id)
                  ->orWhereIn('user_id', $followingIds);
            })
            ->latest()
            ->paginate($perPage);
    }

    public function createPost(
        User $user,
        array $data,
        ?UploadedFile $media = null
    ): Post {
        $mediaPath = $media?->store('posts', 'public');

        $post = Post::create([
            'user_id'    => $user->id,
            'clan_id'    => $data['clan_id']  ?? null,
            'type'       => $data['type']     ?? 'general',
            'content'    => $this->profanity->clean($data['content']),
            'media_path' => $mediaPath,
        ]);

        $user->profile()->increment('total_posts');

        return $post->load(['user.profile', 'clan']);
    }

    public function deletePost(Post $post): void
    {
        if ($post->media_path) {
            Storage::disk('public')->delete($post->media_path);
        }
        $post->user->profile()->decrement('total_posts');
        $post->delete(); // soft delete
    }
}
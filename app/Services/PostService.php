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

    public function getFeed(?User $user = null, int $perPage = 15, ?string $query = null, ?string $type = null): LengthAwarePaginator
    {
        $q = Post::with(['user.profile', 'clan', 'reactions', 'comments.user.profile'])->latest();

        if ($user) {
            $followingIds = $user->following()->pluck('following_id');

            $q->where(function ($q2) use ($user, $followingIds) {
                // Own posts always visible
                $q2->where('user_id', $user->id)
                    // Global posts from anyone
                ->orWhere('visibility', 'global')
                    // Followers-only posts, but only if I follow them
                ->orWhere(function ($q3) use ($followingIds) {
                    $q3->where('visibility', 'followers')
                        ->whereIn('user_id', $followingIds);
                });
            });
        } else {
            // Guests only see global posts
            $q->where('visibility', 'global');
        }

        if ($query) $q->where('content', 'like', "%{$query}%");
        if ($type)  $q->where('type', $type);

        return $q->paginate($perPage)->withQueryString();
    }

    public function createPost(User $user, array $data, ?UploadedFile $media = null): Post
    {
        $mediaPath = $media?->store('posts', 'public');

        $post = Post::create([
            'user_id'     => $user->id,
            'clan_id'     => $data['clan_id'] ?? null,
            'type'        => $data['type'] ?? 'general',
            'visibility'  => $data['visibility'] ?? 'global',
            'content'     => $this->profanity->clean($data['content']),
            'media_path'  => $mediaPath,
            'youtube_url' => $data['youtube_url'] ?? null,
        ]);

        $user->profile()->increment('total_posts');

        return $post->load(['user.profile', 'clan']);
    }

    public function updatePost(Post $post, array $data, ?UploadedFile $media = null): Post
    {
        $updateData = ['content' => $this->profanity->clean($data['content'])];

        if ($media) {
            if ($post->media_path) {
                Storage::disk('public')->delete($post->media_path);
            }
            $updateData['media_path'] = $media->store('posts', 'public');
        }

        if (array_key_exists('youtube_url', $data)) {
            $updateData['youtube_url'] = $data['youtube_url'];
        }

        $post->update($updateData);

        return $post->fresh(['user.profile', 'clan']);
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
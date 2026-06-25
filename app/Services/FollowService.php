<?php
namespace App\Services;

use App\Models\Follow;
use App\Models\User;

class FollowService
{
    public function __construct(
        protected NotificationService $notifications
    ) {}

    public function getFollowers(User $user, int $perPage = 20)
    {
        return $user->followers()
            ->with('follower.profile')
            ->latest()
            ->paginate($perPage)
            ->through(fn($follow) => $follow->follower);
    }

    public function getFollowing(User $user, int $perPage = 20)
    {
        return $user->following()
            ->with('following.profile')
            ->latest()
            ->paginate($perPage)
            ->through(fn($follow) => $follow->following);
    }

    public function follow(User $follower, User $target): void
    {
        if ($follower->id === $target->id) return;
        if ($follower->isFollowing($target)) return;

        Follow::create([
            'follower_id'  => $follower->id,
            'following_id' => $target->id,
        ]);

        $target->profile()->increment('total_followers');
        $follower->profile()->increment('total_following');

        $this->notifications->notify(
            user: $target,
            actor: $follower,
            type: 'followed_you',
            notifiable: $follower,
        );
    }

    public function unfollow(User $follower, User $target): void
    {
        $deleted = Follow::where('follower_id', $follower->id)
            ->where('following_id', $target->id)
            ->delete();

        if ($deleted) {
            $target->profile()->decrement('total_followers');
            $follower->profile()->decrement('total_following');
        }
    }
}
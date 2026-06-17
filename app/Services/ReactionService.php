<?php
namespace App\Services;

use App\Models\Post;
use App\Models\Reaction;
use App\Models\User;

class ReactionService
{
    public function __construct(
        protected NotificationService $notifications
    ) {}

    public function react(User $user, Post $post, string $type): array
    {
        $existing = Reaction::where('post_id', $post->id)
            ->where('user_id', $user->id)
            ->first();

        if ($existing) {
            if ($existing->type->value === $type) {
                $existing->delete();
                $post->decrement('reactions_count');
                return ['action' => 'removed', 'type' => $type];
            }
            $existing->update(['type' => $type]);
            return ['action' => 'switched', 'type' => $type];
        }

        Reaction::create([
            'post_id' => $post->id,
            'user_id' => $user->id,
            'type'    => $type,
        ]);

        $post->increment('reactions_count');

        $this->notifications->notify(
            user: $post->user,
            actor: $user,
            type: 'reacted_to_post',
            notifiable: $post,
        );

        return ['action' => 'added', 'type' => $type];
    }
}
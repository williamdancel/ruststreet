<?php
namespace App\Services;

use App\Models\Comment;
use App\Models\Post;
use App\Models\User;

class CommentService
{
    public function __construct(
        protected ProfanityService $profanity,
        protected NotificationService $notifications
    ) {}

    public function addComment(User $user, Post $post, string $content): Comment
    {
        $comment = Comment::create([
            'post_id' => $post->id,
            'user_id' => $user->id,
            'content' => $this->profanity->clean($content),
        ]);

        $post->increment('comments_count');

        $this->notifications->notify(
            user: $post->user,
            actor: $user,
            type: 'commented_on_post',
            notifiable: $post,
        );

        return $comment->load('user.profile');
    }

    public function updateComment(Comment $comment, string $content): Comment
    {
        $comment->update(['content' => $this->profanity->clean($content)]);
        return $comment->fresh('user.profile');
    }

    public function deleteComment(Comment $comment): void
    {
        $comment->post->decrement('comments_count');
        $comment->delete();
    }
}
<?php
namespace App\Services;

use App\Models\Notification;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;

class NotificationService
{
    public function notify(
        User $user,
        User $actor,
        string $type,
        Model $notifiable
    ): void {
        if ($user->id === $actor->id) return;

        Notification::create([
            'user_id'         => $user->id,
            'actor_id'        => $actor->id,
            'type'            => $type,
            'notifiable_type' => get_class($notifiable),
            'notifiable_id'   => $notifiable->id,
            'is_read'         => false,
        ]);
    }

    public function getForUser(User $user, int $perPage = 20): LengthAwarePaginator
    {
        return $user->appNotifications()
            ->with('actor.profile')
            ->paginate($perPage);
    }

    public function markAllRead(User $user): void
    {
        $user->appNotifications()
            ->where('is_read', false)
            ->update(['is_read' => true]);
    }

    public function markOneRead(Notification $notification): void
    {
        $notification->markAsRead();
    }
}
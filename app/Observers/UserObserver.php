<?php
namespace App\Observers;

use App\Models\User;
use Illuminate\Support\Str;

class UserObserver
{
    public function creating(User $user): void
    {
        if (empty($user->ruststreet_uid)) {
            do {
                $uid = 'RS-' . strtoupper(Str::random(8));
            } while (User::where('ruststreet_uid', $uid)->exists());

            $user->ruststreet_uid = $uid;
        }
    }

    public function created(User $user): void
    {
        // Ensure every user has a profile row so counters work correctly
        $user->profile()->firstOrCreate(['user_id' => $user->id]);
    }
}
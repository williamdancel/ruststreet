<?php
namespace App\Services;

use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class UserService
{
    public function __construct(
        protected ProfanityService $profanity
    ) {}

    public function updateProfile(User $user, array $data): User
    {
        $user->update([
            'name' => $data['name'] ?? $user->name,
            'bio'  => isset($data['bio'])
                ? $this->profanity->clean($data['bio'])
                : $user->bio,
        ]);

        $user->profile()->updateOrCreate(
            ['user_id' => $user->id],
            [
                'display_name' => $data['display_name'] ?? null,
                'location'     => $data['location']     ?? null,
                'game_tag'     => $data['game_tag']     ?? null,
                'roles'        => $data['roles']        ?? [],
                'discord'      => $data['discord']        ?? null,
                'youtube'      => $data['youtube']        ?? null,
                'steam'        => $data['steam']          ?? null,
            ]
        );

        return $user->fresh(['profile']);
    }

    public function updateAvatar(User $user, UploadedFile $file): User
    {
        if ($user->avatar) {
            Storage::disk('public')->delete($user->avatar);
        }
        $user->update(['avatar' => $file->store('avatars', 'public')]);
        return $user;
    }

    public function updateBackgroundImage(User $user, UploadedFile $file): User
    {
        if ($user->background_image) {
            Storage::disk('public')->delete($user->background_image);
        }
        $user->update(['background_image' => $file->store('backgrounds', 'public')]);
        return $user;
    }

    public function updateBackgroundMusic(User $user, string $youtubeUrl): User
    {
        $user->update(['background_music' => $youtubeUrl]);
        return $user;
    }

    public function deleteAccount(User $user): void
    {
        $user->delete(); // soft delete
    }
}
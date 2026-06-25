<?php
namespace App\Services;

use App\Enums\ClanRoleEnum;
use App\Models\Clan;
use App\Models\ClanMember;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ClanService
{
    public function __construct(
        protected ProfanityService $profanity,
        protected NotificationService $notifications
    ) {}

    public function createClan(User $owner, array $data): Clan
    {
        $existingClan = Clan::where('owner_id', $owner->id)->whereNull('deleted_at')->exists();
        if ($existingClan) {
            throw new \Exception('You can only own one clan at a time.');
        }

        $clan = Clan::create([
            'owner_id'    => $owner->id,
            'name'        => $data['name'],
            'slug'        => Str::slug($data['name']) . '-' . Str::random(4),
            'description' => isset($data['description']) ? $this->profanity->clean($data['description']) : null,
            'discord'     => $data['discord'] ?? null,
            'region'      => $data['region'] ?? null,
            'platforms'   => $data['platforms'] ?? [],
            'status'      => 'active',
        ]);

        ClanMember::create([
            'clan_id' => $clan->id, 'user_id' => $owner->id,
            'role' => ClanRoleEnum::LEADER->value, 'joined_at' => now(),
        ]);

        return $clan->load('owner', 'clanMembers');
    }

    public function updateClan(Clan $clan, array $data): Clan
    {
        $clan->update([
            'name'        => $data['name'] ?? $clan->name,
            'description' => isset($data['description']) ? $this->profanity->clean($data['description']) : $clan->description,
            'discord'     => $data['discord']   ?? $clan->discord,
            'region'      => $data['region']    ?? $clan->region,
            'platforms'   => $data['platforms']  ?? $clan->platforms,
        ]);

        return $clan->fresh();
    }

    public function updateAvatar(Clan $clan, UploadedFile $file): Clan
    {
        if ($clan->avatar) Storage::disk('public')->delete($clan->avatar);
        $clan->update(['avatar' => $file->store('clan-avatars', 'public')]);
        return $clan;
    }

    public function updateBackgroundImage(Clan $clan, UploadedFile $file): Clan
    {
        if ($clan->background_image) Storage::disk('public')->delete($clan->background_image);
        $clan->update(['background_image' => $file->store('clan-backgrounds', 'public')]);
        return $clan;
    }

    public function updateBackgroundMusic(Clan $clan, string $youtubeUrl): Clan
    {
        $clan->update(['background_music' => $youtubeUrl]);
        return $clan;
    }

    public function joinClan(User $user, Clan $clan): ClanMember
    {
        $existing = ClanMember::where('clan_id', $clan->id)
            ->where('user_id', $user->id)
            ->first();

        if ($existing) {
            // Rejoin — clear left_at
            $existing->update(['left_at' => null, 'joined_at' => now()]);
            return $existing;
        }

        $member = ClanMember::create([
            'clan_id'   => $clan->id,
            'user_id'   => $user->id,
            'role'      => ClanRoleEnum::RECRUIT->value,
            'joined_at' => now(),
        ]);

        $this->notifications->notify(
            user: $clan->owner,
            actor: $user,
            type: 'joined_clan',
            notifiable: $clan,
        );

        return $member;
    }

    public function leaveClan(User $user, Clan $clan): void
    {
        ClanMember::where('clan_id', $clan->id)
            ->where('user_id', $user->id)
            ->whereNot('role', ClanRoleEnum::LEADER->value)
            ->update(['left_at' => now()]);
    }

    public function kickMember(Clan $clan, User $target): void
    {
        ClanMember::where('clan_id', $clan->id)
            ->where('user_id', $target->id)
            ->whereNot('role', ClanRoleEnum::LEADER->value)
            ->update(['left_at' => now()]);
    }

    public function changeRole(Clan $clan, User $target, string $role): void
    {
        ClanMember::where('clan_id', $clan->id)
            ->where('user_id', $target->id)
            ->whereNull('left_at')
            ->update(['role' => $role]);
    }

    public function deleteClan(Clan $clan): void
    {
        $clan->delete(); // soft delete
    }
}
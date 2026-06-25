<?php
namespace App\Services;

use App\Enums\ApplicationStatusEnum;
use App\Enums\ClanRoleEnum;
use App\Models\Clan;
use App\Models\ClanApplication;
use App\Models\ClanMember;
use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;

class ClanApplicationService
{
    public function __construct(
        protected NotificationService $notifications
    ) {}

    public function apply(User $user, Clan $clan, ?string $message = null): ClanApplication
    {
        // Check if already a member
        $isMember = ClanMember::where('clan_id', $clan->id)
            ->where('user_id', $user->id)
            ->whereNull('left_at')
            ->exists();

        if ($isMember) {
            throw new \Exception('You are already a member of this clan.');
        }

        return ClanApplication::updateOrCreate(
            ['clan_id' => $clan->id, 'user_id' => $user->id],
            [
                'message'     => $message,
                'status'      => ApplicationStatusEnum::Pending,
                'reviewed_by' => null,
                'reviewed_at' => null,
            ]
        );
    }

    public function approve(ClanApplication $application, User $reviewer): void
    {
        $application->update([
            'status'      => ApplicationStatusEnum::Approved,
            'reviewed_by' => $reviewer->id,
            'reviewed_at' => now(),
        ]);

        // Add as clan member with recruit role
        ClanMember::updateOrCreate(
            ['clan_id' => $application->clan_id, 'user_id' => $application->user_id],
            ['role' => ClanRoleEnum::RECRUIT->value, 'joined_at' => now(), 'left_at' => null]
        );

        $this->notifications->notify(
            user: $application->user,
            actor: $reviewer,
            type: 'joined_clan',
            notifiable: $application->clan,
        );
    }

    public function reject(ClanApplication $application, User $reviewer): void
    {
        $application->update([
            'status'      => ApplicationStatusEnum::Rejected,
            'reviewed_by' => $reviewer->id,
            'reviewed_at' => now(),
        ]);
    }

    public function getPendingForClan(Clan $clan, int $perPage = 20): LengthAwarePaginator
    {
        return $clan->pendingApplications()
            ->with(['user.profile', 'user.playerStat'])
            ->latest()
            ->paginate($perPage);
    }
}
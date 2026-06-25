<?php
namespace App\Services;

use App\Models\PlayerScreenshot;
use App\Models\PlayerServer;
use App\Models\PlayerStat;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class PlayerStatService
{
    public function updateStats(User $user, array $data): PlayerStat
    {
        return PlayerStat::updateOrCreate(
            ['user_id' => $user->id],
            array_merge(
                ['hours_played' => $data['hours_played'] ?? null, 'group_preference' => $data['group_preference'] ?? null,
                'favorite_weapon' => $data['favorite_weapon'] ?? null, 'favorite_monument' => $data['favorite_monument'] ?? null],
                collect(PlayerStat::$skillColumns)->keys()
                    ->mapWithKeys(fn($key) => [$key => $data[$key] ?? null])
                    ->toArray()
            )
        );
    }

    public function syncServers(User $user, array $servers): void
    {
        // Delete old servers and re-insert fresh
        $user->playerServers()->delete();

        foreach ($servers as $server) {
            PlayerServer::create([
                'user_id'     => $user->id,
                'server_name' => $server['server_name'],
                'region'      => $server['region'],
            ]);
        }
    }

    public function addScreenshot(
        User $user,
        UploadedFile $file,
        string $type,
        ?string $caption = null
    ): PlayerScreenshot {
        // Enforce 5 total screenshots across all types
        $total = $user->playerScreenshots()->count();

        if ($total >= 5) {
            throw new \Exception('Maximum of 5 screenshots allowed across all types.');
        }

        $path = $file->store('screenshots', 'public');

        return PlayerScreenshot::create([
            'user_id' => $user->id,
            'type'    => $type,
            'path'    => $path,
            'caption' => $caption,
        ]);
    }

    public function deleteScreenshot(PlayerScreenshot $screenshot): void
    {
        Storage::disk('public')->delete($screenshot->path);
        $screenshot->delete();
    }
}
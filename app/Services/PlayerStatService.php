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
            [
                'hours_played'              => $data['hours_played']             ?? null,
                'group_preference'          => $data['group_preference']         ?? null,
                'favorite_weapon'           => $data['favorite_weapon']          ?? null,
                'skill_raider'              => $data['skill_raider']             ?? null,
                'skill_pvp'                 => $data['skill_pvp']                ?? null,
                'skill_node_farmer'         => $data['skill_node_farmer']        ?? null,
                'skill_tea_farmer'          => $data['skill_tea_farmer']         ?? null,
                'skill_fish_farmer'         => $data['skill_fish_farmer']        ?? null,
                'skill_monument_knowledge'  => $data['skill_monument_knowledge'] ?? null,
                'skill_components_farmer'   => $data['skill_components_farmer']  ?? null,
                'skill_electrician'         => $data['skill_electrician']        ?? null,
                'skill_base_build'          => $data['skill_base_build']         ?? null,
            ]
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
<?php
namespace App\Http\Controllers;

use App\Enums\FavoriteWeaponEnum;
use App\Enums\GroupPreferenceEnum;
use App\Enums\HoursPlayedEnum;
use App\Enums\RegionEnum;
use App\Enums\ScreenshotTypeEnum;
use App\Models\PlayerScreenshot;
use App\Services\PlayerStatService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PlayerStatController extends Controller
{
    public function __construct(protected PlayerStatService $statService) {}

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'hours_played'             => ['nullable', \Illuminate\Validation\Rule::enum(HoursPlayedEnum::class)],
            'group_preference'         => ['nullable', \Illuminate\Validation\Rule::enum(GroupPreferenceEnum::class)],
            'favorite_weapon'          => ['nullable', \Illuminate\Validation\Rule::enum(FavoriteWeaponEnum::class)],
            'skill_raider'             => 'nullable|integer|min:1|max:5',
            'skill_pvp'                => 'nullable|integer|min:1|max:5',
            'skill_node_farmer'        => 'nullable|integer|min:1|max:5',
            'skill_tea_farmer'         => 'nullable|integer|min:1|max:5',
            'skill_fish_farmer'        => 'nullable|integer|min:1|max:5',
            'skill_monument_knowledge' => 'nullable|integer|min:1|max:5',
            'skill_components_farmer'  => 'nullable|integer|min:1|max:5',
            'skill_electrician'        => 'nullable|integer|min:1|max:5',
            'skill_base_build'         => 'nullable|integer|min:1|max:5',
        ]);

        $this->statService->updateStats(auth()->user(), $data);

        return back()->with('success', 'Stats updated.');
    }

    public function syncServers(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'servers'              => 'required|array|max:10',
            'servers.*.server_name' => 'required|string|max:100',
            'servers.*.region'     => ['required', \Illuminate\Validation\Rule::enum(RegionEnum::class)],
        ]);

        $this->statService->syncServers(auth()->user(), $data['servers']);

        return back()->with('success', 'Servers updated.');
    }

    public function addScreenshot(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'screenshot' => 'required|image|max:5120',
            'type'       => ['required', \Illuminate\Validation\Rule::enum(ScreenshotTypeEnum::class)],
            'caption'    => 'nullable|string|max:255',
        ]);

        $this->statService->addScreenshot(
            auth()->user(),
            $request->file('screenshot'),
            $data['type'],
            $data['caption'] ?? null,
        );

        return back()->with('success', 'Screenshot uploaded.');
    }

    public function deleteScreenshot(PlayerScreenshot $screenshot): RedirectResponse
    {
        abort_if($screenshot->user_id !== auth()->id(), 403);
        $this->statService->deleteScreenshot($screenshot);
        return back()->with('success', 'Screenshot deleted.');
    }
}
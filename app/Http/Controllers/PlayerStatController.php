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
use App\Enums\FavoriteMonumentEnum;

class PlayerStatController extends Controller
{
    public function __construct(protected PlayerStatService $statService) {}

    public function update(Request $request): RedirectResponse
    {
        $skillRules = collect(\App\Models\PlayerStat::$skillColumns)->keys()
            ->mapWithKeys(fn($key) => [$key => 'nullable|integer|min:1|max:5'])
            ->toArray();

        $data = $request->validate(array_merge([
            'hours_played'      => ['nullable', \Illuminate\Validation\Rule::enum(HoursPlayedEnum::class)],
            'group_preference'  => ['nullable', \Illuminate\Validation\Rule::enum(GroupPreferenceEnum::class)],
            'favorite_weapon'   => ['nullable', \Illuminate\Validation\Rule::enum(FavoriteWeaponEnum::class)],
            'favorite_monument' => ['nullable', \Illuminate\Validation\Rule::enum(FavoriteMonumentEnum::class)],
        ], $skillRules));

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
            [
                'screenshot.mimes' => 'Only PNG, JPG, JPEG, or WEBP images are allowed.',
                'screenshot.max'   => 'Screenshot must be under 5MB.',
            ]
        ]);

        try {
            $this->statService->addScreenshot(
                auth()->user(), $request->file('screenshot'), $data['type'], $data['caption'] ?? null,
            );
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Screenshot uploaded.');
    }

    public function deleteScreenshot(PlayerScreenshot $screenshot): RedirectResponse
    {
        abort_if($screenshot->user_id !== auth()->id(), 403);
        $this->statService->deleteScreenshot($screenshot);
        return back()->with('success', 'Screenshot deleted.');
    }
}
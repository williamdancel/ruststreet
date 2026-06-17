<?php
namespace App\Http\Controllers;

use App\Services\UserService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class UserController extends Controller
{
    public function __construct(protected UserService $userService) {}

    public function show(string $name): Response
    {
        $user = \App\Models\User::with([
            'profile', 'playerStat', 'playerServers',
            'playerScreenshots', 'activeClans', 'pastClans',
        ])->where('name', $name)->firstOrFail();

        return Inertia::render('Profile/Show', [
            'profileUser'  => $user,
            'isFollowing'  => auth()->user()->isFollowing($user),
            'isOwnProfile' => auth()->id() === $user->id,
        ]);
    }

    public function edit(): Response
    {
        $user = auth()->user()->load([
            'profile', 'playerStat', 'playerServers', 'playerScreenshots',
        ]);

        return Inertia::render('Profile/Edit', ['user' => $user]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name'         => 'sometimes|string|max:255',
            'bio'          => 'sometimes|nullable|string|max:1000',
            'display_name' => 'sometimes|nullable|string|max:255',
            'location' => 'sometimes|nullable|string|max:2',
            'game_tag'     => 'sometimes|nullable|string|max:100',
            'roles'        => 'sometimes|nullable|array',
            'roles.*'      => 'string',
            'discord' => 'sometimes|nullable|string|max:100',
            'youtube' => 'sometimes|nullable|url|max:255',
            'steam'   => 'sometimes|nullable|url|max:255',
        ]);

        $this->userService->updateProfile(auth()->user(), $data);

        return back()->with('success', 'Profile updated.');
    }

    public function updateAvatar(Request $request): RedirectResponse
    {
        $request->validate(['avatar' => 'required|image|max:2048']);
        $this->userService->updateAvatar(auth()->user(), $request->file('avatar'));
        return back()->with('success', 'Avatar updated.');
    }

    public function updateBackgroundImage(Request $request): RedirectResponse
    {
        $request->validate(['background_image' => 'required|image|max:5120']);
        $this->userService->updateBackgroundImage(auth()->user(), $request->file('background_image'));
        return back()->with('success', 'Background updated.');
    }

    public function updateBackgroundMusic(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'background_music' => [
                'required',
                'url',
                'regex:/^(https?:\/\/)?(www\.)?(youtube\.com\/watch\?v=|youtu\.be\/)[\w\-]{11}/',
            ],
        ]);

        $this->userService->updateBackgroundMusic(auth()->user(), $data['background_music']);
        return back()->with('success', 'Background music updated.');
    }
}
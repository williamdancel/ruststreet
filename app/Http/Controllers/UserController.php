<?php
namespace App\Http\Controllers;

use App\Services\UserService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use App\Models\User;

class UserController extends Controller
{
    public function __construct(protected UserService $userService) {}

    public function show(string $name): Response
    {
        $user = User::with([
            'profile', 'playerStat', 'playerServers', 'playerScreenshots',
            'posts.user.profile', 'posts.clan', 'posts.reactions', 'posts.comments.user.profile',
            'activeClans', 'pastClans',
        ])->where('name', $name)->firstOrFail();

        $authId = auth()->id();
        $user->posts->each(function ($post) use ($authId) {
            $post->user_reaction = $authId
                ? $post->reactions->firstWhere('user_id', $authId)
                : null;
        });

        $user->activeClans->each(fn($c) => $c->append(['avatar_url', 'background_url']));
        $user->pastClans->each(fn($c) => $c->append(['avatar_url', 'background_url']));
        $user->playerScreenshots->each(fn($s) => $s->append('url'));

        return Inertia::render('profile/Show', [
            'profileUser'  => array_merge($user->toArray(), [
                'avatar_url'     => $user->avatar_url,
                'background_url' => $user->background_url,
            ]),
            'isFollowing'  => auth()->check() ? auth()->user()->isFollowing($user) : false,
            'isOwnProfile' => auth()->check() && auth()->id() === $user->id,
        ]);
    }

    public function edit(): Response
    {
        $user = auth()->user()->load([
            'profile', 'playerStat', 'playerServers', 'playerScreenshots',
        ]);

        return Inertia::render('profile/Edit', ['user' => $user]);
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
        $request->validate([
        'avatar' => 'required|file|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'avatar.mimes' => 'Only PNG, JPG, JPEG, or WEBP images are allowed.',
            'avatar.max'   => 'Avatar must be under 2MB.',
        ]);
        
        $this->userService->updateAvatar(auth()->user(), $request->file('avatar'));
        return back()->with('success', 'Avatar updated.');
    }

    public function updateBackgroundImage(Request $request): RedirectResponse
    {
        $request->validate([
        'background_image' => 'required|file|mimes:jpg,jpeg,png,webp|max:5120',
        ], [
            'background_image.mimes' => 'Only PNG, JPG, JPEG, or WEBP images are allowed.',
            'background_image.max'   => 'Background Image must be under 5MB.',
        ]);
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

    public function followers(string $name): Response
    {
        $user = User::where('name', $name)->firstOrFail();
        $followers = app(\App\Services\FollowService::class)->getFollowers($user);

        $followingIds = auth()->check()
            ? auth()->user()->following()->pluck('following_id')->toArray()
            : [];

        return Inertia::render('profile/Followers', [
            'profileUser'  => $user,
            'followers'    => $followers,
            'followingIds' => $followingIds,
        ]);
    }

    public function following(string $name): Response
    {
        $user = User::where('name', $name)->firstOrFail();
        $following = app(\App\Services\FollowService::class)->getFollowing($user);

        $followingIds = auth()->check()
            ? auth()->user()->following()->pluck('following_id')->toArray()
            : [];

        return Inertia::render('profile/Following', [
            'profileUser'   => $user,
            'following'     => $following,
            'followingIds'  => $followingIds,
        ]);
    }
}
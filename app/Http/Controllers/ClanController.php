<?php
namespace App\Http\Controllers;

use App\Enums\ClanRoleEnum;
use App\Models\Clan;
use App\Models\User;
use App\Services\ClanService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;
use App\Enums\RegionEnum;
use App\Enums\PlatformEnum;

class ClanController extends Controller
{
    public function __construct(protected ClanService $clanService) {}

    public function show(Clan $clan): Response
    {
        $clan->load([
            'owner.profile', 'activeMembers.user.profile',
            'posts.user.profile', 'posts.clan', 'posts.reactions', 'posts.comments.user.profile',
        ]);

        $authId = auth()->id();
        $clan->posts->each(function ($post) use ($authId) {
            $post->user_reaction = $authId
                ? $post->reactions->firstWhere('user_id', $authId)
                : null;
        });

        $myRole = auth()->check() ? $clan->getMemberRole(auth()->user()) : null;
        $isMember = auth()->check() ? $clan->activeMembers()->where('user_id', auth()->id())->exists() : false;
        $hasPendingApplication = auth()->check()
            ? $clan->applications()->where('user_id', auth()->id())->where('status', 'pending')->exists()
            : false;

        return Inertia::render('clan/Show', [
            'clan'                  => $clan,
            'myRole'                => $myRole,
            'isMember'               => $isMember,
            'isOwner'                => auth()->check() && $clan->isOwner(auth()->user()),
            'hasPendingApplication'  => $hasPendingApplication,
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('clan/Create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name'        => 'required|string|max:100',
            'description' => 'nullable|string|max:1000',
            'discord'     => 'sometimes|nullable|string|max:100',
            'region'      => ['nullable', Rule::enum(RegionEnum::class)],
            'platforms'   => 'nullable|array',
            'platforms.*' => [Rule::enum(PlatformEnum::class)],
        ]);

        try {
            $clan = $this->clanService->createClan(auth()->user(), $data);
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('clans.show', $clan)->with('success', 'Clan created successfully.');
    }
    public function update(Request $request, Clan $clan): RedirectResponse
    {
        abort_if(!$clan->isOwner(auth()->user()), 403);

        $data = $request->validate([
            'name'        => 'sometimes|string|max:100',
            'description' => 'nullable|string|max:1000',
            'discord'     => 'sometimes|nullable|string|max:100',
            'region'      => ['nullable', Rule::enum(RegionEnum::class)],
            'platforms'   => 'nullable|array',
            'platforms.*' => [Rule::enum(PlatformEnum::class)],
        ]);

        $this->clanService->updateClan($clan, $data);

        return back()->with('success', 'Clan updated.');
    }

    public function updateAvatar(Request $request, Clan $clan): RedirectResponse
    {
        abort_if(!$clan->isOwner(auth()->user()), 403);
        $request->validate([
        'avatar' => 'required|file|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'avatar.mimes' => 'Only PNG, JPG, JPEG, or WEBP images are allowed.',
            'avatar.max'   => 'Avatar must be under 2MB.',
        ]);
        $this->clanService->updateAvatar($clan, $request->file('avatar'));
        return back()->with('success', 'Clan avatar updated.');
    }

    public function updateBackgroundImage(Request $request, Clan $clan): RedirectResponse
    {
        abort_if(!$clan->isOwner(auth()->user()), 403);
        $request->validate([
        'background_image' => 'required|file|mimes:jpg,jpeg,png,webp|max:5120',
        ], [
            'background_image.mimes' => 'Only PNG, JPG, JPEG, or WEBP images are allowed.',
            'background_image.max'   => 'Background Image must be under 5MB.',
        ]);
        $this->clanService->updateBackgroundImage($clan, $request->file('background_image'));
        return back()->with('success', 'Background updated.');
    }

    public function updateBackgroundMusic(Request $request, Clan $clan): RedirectResponse
    {
        abort_if(!$clan->isOwner(auth()->user()), 403);

        $data = $request->validate([
            'background_music' => [
                'required',
                'url',
                'regex:/^(https?:\/\/)?(www\.)?(youtube\.com\/watch\?v=|youtu\.be\/)[\w\-]{11}/',
            ],
        ]);

        $this->clanService->updateBackgroundMusic($clan, $data['background_music']);
        return back()->with('success', 'Background music updated.');
    }

    public function edit(Clan $clan): Response
    {
        abort_if(!$clan->isOwner(auth()->user()), 403);

        return Inertia::render('clan/Edit', ['clan' => $clan]);
    }

    public function join(Clan $clan): RedirectResponse
    {
        $this->clanService->joinClan(auth()->user(), $clan);
        return back()->with('success', 'Joined clan.');
    }

    public function leave(Clan $clan): RedirectResponse
    {
        $this->clanService->leaveClan(auth()->user(), $clan);
        return back()->with('success', 'Left clan.');
    }

    public function kick(Clan $clan, User $user): RedirectResponse
    {
        $role = $clan->getMemberRole(auth()->user());
        abort_if(!in_array($role, ['leader', 'captain']), 403);
        $this->clanService->kickMember($clan, $user);
        return back()->with('success', 'Member kicked.');
    }

    public function changeRole(Request $request, Clan $clan, User $user): RedirectResponse
    {
        abort_if(!$clan->isOwner(auth()->user()), 403);

        $data = $request->validate([
            'role' => ['required', Rule::enum(ClanRoleEnum::class)],
        ]);

        $this->clanService->changeRole($clan, $user, $data['role']);
        return back()->with('success', 'Role updated.');
    }

    public function destroy(Clan $clan): RedirectResponse
    {
        abort_if(!$clan->isOwner(auth()->user()), 403);
        $this->clanService->deleteClan($clan);
        return redirect()->route('feed.index')->with('success', 'Clan deleted.');
    }
}
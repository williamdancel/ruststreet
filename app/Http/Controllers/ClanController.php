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

class ClanController extends Controller
{
    public function __construct(protected ClanService $clanService) {}

    public function show(Clan $clan): Response
    {
        $clan->load(['owner.profile', 'activeMembers.user.profile', 'posts.user.profile']);

        return Inertia::render('Clan/Show', [
            'clan'      => $clan,
            'myRole'    => $clan->getMemberRole(auth()->user()),
            'isMember'  => $clan->activeMembers()->where('user_id', auth()->id())->exists(),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Clan/Create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name'        => 'required|string|max:100',
            'description' => 'nullable|string|max:1000',
        ]);

        $clan = $this->clanService->createClan(auth()->user(), $data);

        return redirect()->route('clans.show', $clan)->with('success', 'Clan created.');
    }

    public function update(Request $request, Clan $clan): RedirectResponse
    {
        abort_if(!$clan->isOwner(auth()->user()), 403);

        $data = $request->validate([
            'name'        => 'sometimes|string|max:100',
            'description' => 'nullable|string|max:1000',
            'discord' => 'sometimes|nullable|string|max:100',
        ]);

        $this->clanService->updateClan($clan, $data);

        return back()->with('success', 'Clan updated.');
    }

    public function updateAvatar(Request $request, Clan $clan): RedirectResponse
    {
        abort_if(!$clan->isOwner(auth()->user()), 403);
        $request->validate(['avatar' => 'required|image|max:2048']);
        $this->clanService->updateAvatar($clan, $request->file('avatar'));
        return back()->with('success', 'Clan avatar updated.');
    }

    public function updateBackgroundImage(Request $request, Clan $clan): RedirectResponse
    {
        abort_if(!$clan->isOwner(auth()->user()), 403);
        $request->validate(['background_image' => 'required|image|max:5120']);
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
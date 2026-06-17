<?php
namespace App\Http\Controllers;

use App\Models\User;
use App\Services\FollowService;
use Illuminate\Http\RedirectResponse;

class FollowController extends Controller
{
    public function __construct(protected FollowService $followService) {}

    public function follow(User $user): RedirectResponse
    {
        $this->followService->follow(auth()->user(), $user);
        return back()->with('success', 'Followed.');
    }

    public function unfollow(User $user): RedirectResponse
    {
        $this->followService->unfollow(auth()->user(), $user);
        return back()->with('success', 'Unfollowed.');
    }
}
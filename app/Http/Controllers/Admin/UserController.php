<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class UserController extends Controller
{
    public function index(): Response
    {
        $users = User::withTrashed()
            ->with('profile')
            ->latest()
            ->paginate(20);

        return Inertia::render('Admin/Users/Index', ['users' => $users]);
    }

    public function ban(User $user): RedirectResponse
    {
        $user->update(['status' => 'banned']);
        $user->delete(); // soft delete
        return back()->with('success', 'User banned.');
    }

    public function unban(User $user): RedirectResponse
    {
        $user->restore();
        $user->update(['status' => 'active']);
        return back()->with('success', 'User unbanned.');
    }

    public function destroy(User $user): RedirectResponse
    {
        $user->forceDelete();
        return back()->with('success', 'User permanently deleted.');
    }
}
<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class UserController extends Controller
{
    public function index(Request $request): Response
    {
        $tab = $request->get('tab', 'active');

        $query = User::with('profile')->latest();

        if ($tab === 'deleted') {
            $query->onlyTrashed();
        } else {
            $query->withoutTrashed();
        }

        $users = $query->paginate(20)->withQueryString();

        return Inertia::render('admin/users/Index', [
            'users' => $users,
            'tab'   => $tab,
        ]);
    }

    public function ban(User $user): RedirectResponse
    {
        $user->update(['status' => 'banned']);
        $user->delete();
        return back()->with('success', 'User banned and soft-deleted.');
    }

    public function unban(User $user): RedirectResponse
    {
        $user->restore();
        $user->update(['status' => 'active']);
        return back()->with('success', 'User restored.');
    }

    public function destroy(User $user): RedirectResponse
    {
        $user->forceDelete();
        return back()->with('success', 'User permanently deleted.');
    }
}
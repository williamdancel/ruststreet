<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Clan;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class ClanController extends Controller
{
    public function index(): Response
    {
        $clans = Clan::withTrashed()
            ->with('owner.profile')
            ->latest()
            ->paginate(20);

        return Inertia::render('Admin/Clans/Index', ['clans' => $clans]);
    }

    public function ban(Clan $clan): RedirectResponse
    {
        $clan->update(['status' => 'banned']);
        $clan->delete();
        return back()->with('success', 'Clan banned.');
    }

    public function restore(Clan $clan): RedirectResponse
    {
        $clan->restore();
        $clan->update(['status' => 'active']);
        return back()->with('success', 'Clan restored.');
    }

    public function destroy(Clan $clan): RedirectResponse
    {
        $clan->forceDelete();
        return back()->with('success', 'Clan permanently deleted.');
    }
}
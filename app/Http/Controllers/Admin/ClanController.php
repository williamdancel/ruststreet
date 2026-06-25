<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Clan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ClanController extends Controller
{
    public function index(Request $request): Response
    {
        $tab = $request->get('tab', 'active');

        $query = Clan::with('owner.profile')->latest();

        if ($tab === 'deleted') {
            $query->onlyTrashed();
        } else {
            $query->withoutTrashed();
        }

        $clans = $query->paginate(20)->withQueryString();

        return Inertia::render('admin/clans/Index', [
            'clans' => $clans,
            'tab'   => $tab,
        ]);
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
<?php
namespace App\Http\Controllers;

use App\Models\Clan;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Http\Request;

class ClanListController extends Controller
{
    public function index(Request $request): Response
    {
        $query = $request->get('q');

        $clans = Clan::with('owner.profile')
            ->withCount('activeMembers')
            ->where('status', 'active')
            ->when($query, fn($q) => $q->where(function ($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                  ->orWhere('description', 'like', "%{$query}%");
            }))
            ->latest()
            ->paginate(24);

        $clans->getCollection()->transform(function ($clan) {
            return array_merge($clan->toArray(), [
                'avatar_url'     => $clan->avatar_url,
                'background_url' => $clan->background_url,
            ]);
        });

        return Inertia::render('clans/Index', [
            'clans' => $clans,
            'query' => $query,
        ]);
    }
}
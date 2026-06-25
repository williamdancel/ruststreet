<?php
namespace App\Http\Controllers;

use App\Models\User;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Http\Request;

class PlayerListController extends Controller
{
    public function index(Request $request): Response
    {
        $query = $request->get('q');

        $players = User::with('profile', 'playerStat')
            ->when($query, fn($q) => $q->where(function ($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                  ->orWhere('ruststreet_uid', 'like', "%{$query}%")
                  ->orWhereHas('profile', fn($p) =>
                      $p->where('game_tag', 'like', "%{$query}%")
                  );
            }))
            ->latest()
            ->paginate(24);

        // Append avatar_url to each player
        $players->getCollection()->transform(function ($user) {
            return array_merge($user->toArray(), [
                'avatar_url' => $user->avatar_url,
            ]);
        });

        return Inertia::render('players/Index', [
            'players' => $players,
            'query'   => $query,
        ]);
    }
}
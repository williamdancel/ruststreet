<?php
namespace App\Services;

use App\Models\Clan;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

class SearchService
{
    public function searchUsers(string $query, int $limit = 15): Collection
    {
        return User::with('profile')
            ->where(function ($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                  ->orWhereHas('profile', fn($p) =>
                      $p->where('display_name', 'like', "%{$query}%")
                        ->orWhere('game_tag', 'like', "%{$query}%")
                  );
            })
            ->limit($limit)
            ->get();
    }

    public function searchClans(string $query, int $limit = 15): Collection
    {
        return Clan::where('status', 'active')
            ->where(function ($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                  ->orWhere('description', 'like', "%{$query}%");
            })
            ->limit($limit)
            ->get();
    }
}
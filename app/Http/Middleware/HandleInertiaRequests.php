<?php
namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    protected $rootView = 'app';

    public function version(Request $request): string|null
    {
        return parent::version($request);
    }

    public function share(Request $request): array
    {
        $user = $request->user();

        return array_merge(parent::share($request), [
            'auth' => [
                'user' => $user ? array_merge($user->toArray(), [
                    'avatar_url'      => $user->avatar_url,
                    'background_url'  => $user->background_url,
                    'active_clans'    => $user->activeClans()
                        ->select('clans.id', 'clans.name', 'clans.slug', 'clans.avatar')
                        ->get()
                        ->map(fn($c) => [
                            'id'         => $c->id,
                            'name'       => $c->name,
                            'slug'       => $c->slug,
                            'avatar_url' => $c->avatar
                                ? asset('storage/' . $c->avatar)
                                : asset('images/default-clan-avatar.png'),
                        ]),
                ]) : null,
            ],
            'flash' => [
                'success' => session('success'),
                'error'   => session('error'),
            ],
            'unreadNotifications' => $user
                ? $user->unreadNotificationsCount()
                : 0,
        ]);
    }
}
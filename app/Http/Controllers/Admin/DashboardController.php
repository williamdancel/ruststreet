<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Clan;
use App\Models\Post;
use App\Models\Report;
use App\Models\User;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Admin/Dashboard', [
            'stats' => [
                'total_users'    => User::count(),
                'total_clans'    => Clan::count(),
                'total_posts'    => Post::count(),
                'pending_reports' => Report::where('status', 'pending')->count(),
            ],
        ]);
    }
}
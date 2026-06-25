<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PostController extends Controller
{
    public function index(Request $request): Response
    {
        $tab = $request->get('tab', 'active');

        $query = Post::with('user.profile', 'clan')->latest();

        if ($tab === 'deleted') {
            $query->onlyTrashed();
        } else {
            $query->withoutTrashed();
        }

        $posts = $query->paginate(20)->withQueryString();

        return Inertia::render('admin/posts/Index', [
            'posts' => $posts,
            'tab'   => $tab,
        ]);
    }

    public function restore(Post $post): RedirectResponse
    {
        $post->restore();
        return back()->with('success', 'Post restored.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        $post->forceDelete();
        return back()->with('success', 'Post permanently deleted.');
    }
}
<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\ClanController as AdminClanController;
use App\Http\Controllers\Admin\PostController as AdminPostController;
use App\Http\Controllers\Auth\ChangePasswordController;
use App\Http\Controllers\ClanApplicationController;
use App\Http\Controllers\ClanController;
use App\Http\Controllers\ClanListController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\FollowController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PlayerListController;
use App\Http\Controllers\PlayerStatController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ReactionController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// ════════════════════════════════════════════════════════════════════════════
// PUBLIC ROUTES — accessible to guests and authenticated users alike
// ════════════════════════════════════════════════════════════════════════════

Route::get('/', [PostController::class, 'index'])->name('home');
Route::get('/feed', [PostController::class, 'index'])->name('feed.index');
Route::get('/players', [PlayerListController::class, 'index'])->name('players.index');
Route::get('/clans', [ClanListController::class, 'index'])->name('clans.index');
Route::get('/u/{name}', [UserController::class, 'show'])->name('users.show');

Route::get('/u/{name}', [UserController::class, 'show'])->name('users.show');
Route::get('/u/{name}/followers', [UserController::class, 'followers'])->name('users.followers');
Route::get('/u/{name}/following', [UserController::class, 'following'])->name('users.following');

// Legal pages
Route::get('/about',   fn() => inertia('legal/About'))->name('about');
Route::get('/privacy', fn() => inertia('legal/Privacy'))->name('privacy');
Route::get('/terms',   fn() => inertia('legal/Terms'))->name('terms');
Route::get('/contact', fn() => inertia('legal/Contact'))->name('contact');

// ════════════════════════════════════════════════════════════════════════════
// FORCE PASSWORD CHANGE — authenticated only, no verification required
// ════════════════════════════════════════════════════════════════════════════

Route::middleware(['auth'])->group(function () {
    Route::get('/password/change', fn() => inertia('auth/ChangePassword'))
        ->name('password.change');
    Route::post('/password/change', [ChangePasswordController::class, 'update'])
        ->name('password.change.update');
});

// ════════════════════════════════════════════════════════════════════════════
// AUTHENTICATED + VERIFIED — all social/interactive actions
// ════════════════════════════════════════════════════════════════════════════

Route::middleware(['auth', 'verified'])->group(function () {

    // Posts
    Route::post('/posts', [PostController::class, 'store'])->name('posts.store');
    Route::patch('/posts/{post}', [PostController::class, 'update'])->name('posts.update');
    Route::delete('/posts/{post}', [PostController::class, 'destroy'])->name('posts.destroy');

    // Comments
    Route::post('/posts/{post}/comments', [CommentController::class, 'store'])->name('comments.store');
    Route::patch('/comments/{comment}', [CommentController::class, 'update'])->name('comments.update');
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');

    // Reactions
    Route::post('/posts/{post}/react', [ReactionController::class, 'toggle'])->name('reactions.toggle');

    // Notifications
    Route::prefix('notifications')->name('notifications.')->group(function () {
        Route::get('/', [NotificationController::class, 'index'])->name('index');
        Route::post('/read-all', [NotificationController::class, 'markAllRead'])->name('read-all');
        Route::post('/{notification}/read', [NotificationController::class, 'markOneRead'])->name('read-one');
    });

    // Profile
    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/edit', [UserController::class, 'edit'])->name('edit');
        Route::patch('/', [UserController::class, 'update'])->name('update');
        Route::post('/avatar', [UserController::class, 'updateAvatar'])->name('avatar');
        Route::post('/background-image', [UserController::class, 'updateBackgroundImage'])->name('background-image');
        Route::patch('/background-music', [UserController::class, 'updateBackgroundMusic'])->name('background-music');
    });

    // Player Stats
    Route::prefix('player-stats')->name('player-stats.')->group(function () {
        Route::patch('/', [PlayerStatController::class, 'update'])->name('update');
        Route::post('/servers', [PlayerStatController::class, 'syncServers'])->name('servers.sync');
        Route::post('/screenshots', [PlayerStatController::class, 'addScreenshot'])->name('screenshots.store');
        Route::delete('/screenshots/{screenshot}', [PlayerStatController::class, 'deleteScreenshot'])->name('screenshots.destroy');
    });

    // Follow
    Route::post('/users/{user}/follow', [FollowController::class, 'follow'])->name('users.follow');
    Route::delete('/users/{user}/follow', [FollowController::class, 'unfollow'])->name('users.unfollow');

    // Reports
    Route::prefix('report')->name('report.')->group(function () {
        Route::post('/post/{post}', [ReportController::class, 'reportPost'])->name('post');
        Route::post('/user/{user}', [ReportController::class, 'reportUser'])->name('user');
        Route::post('/clan/{clan}', [ReportController::class, 'reportClan'])->name('clan');
    });

    // ── Clans ────────────────────────────────────────────────────────────────
    // IMPORTANT: static routes (create, store) MUST be registered before
    // any wildcard {clan:slug} routes, otherwise Laravel tries to resolve
    // "create" as a clan slug and throws a 404 model-not-found error.
    Route::prefix('clans')->name('clans.')->group(function () {
        Route::get('/create', [ClanController::class, 'create'])->name('create');
        Route::post('/', [ClanController::class, 'store'])->name('store');

        Route::patch('/{clan:slug}', [ClanController::class, 'update'])->name('update');
        Route::delete('/{clan:slug}', [ClanController::class, 'destroy'])->name('destroy');
        Route::post('/{clan:slug}/avatar', [ClanController::class, 'updateAvatar'])->name('avatar');
        Route::post('/{clan:slug}/background-image', [ClanController::class, 'updateBackgroundImage'])->name('background-image');
        Route::patch('/{clan:slug}/background-music', [ClanController::class, 'updateBackgroundMusic'])->name('background-music');
        Route::post('/{clan:slug}/join', [ClanController::class, 'join'])->name('join');
        Route::delete('/{clan:slug}/leave', [ClanController::class, 'leave'])->name('leave');
        Route::delete('/{clan:slug}/kick/{user}', [ClanController::class, 'kick'])->name('kick');
        Route::patch('/{clan:slug}/role/{user}', [ClanController::class, 'changeRole'])->name('role');
        Route::get('/{clan:slug}/edit', [ClanController::class, 'edit'])->name('edit');
        Route::get('/{clan:slug}/recruitment', [ClanApplicationController::class, 'index'])->name('recruitment');
        Route::post('/{clan:slug}/apply', [ClanApplicationController::class, 'apply'])->name('apply');
    });

    Route::post('/applications/{application}/approve', [ClanApplicationController::class, 'approve'])->name('applications.approve');
    Route::post('/applications/{application}/reject', [ClanApplicationController::class, 'reject'])->name('applications.reject');

});

// ════════════════════════════════════════════════════════════════════════════
// PUBLIC CLAN PROFILE — registered LAST so /clans/create matches first
// ════════════════════════════════════════════════════════════════════════════

Route::get('/clans/{clan:slug}', [ClanController::class, 'show'])->name('clans.show');

// ════════════════════════════════════════════════════════════════════════════
// ADMIN — auth + verified + admin only
// ════════════════════════════════════════════════════════════════════════════

Route::middleware(['auth', 'verified', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::prefix('users')->name('users.')->group(function () {
        Route::get('/', [AdminUserController::class, 'index'])->name('index');
        Route::post('/{user}/ban', [AdminUserController::class, 'ban'])->name('ban');
        Route::post('/{user}/unban', [AdminUserController::class, 'unban'])->name('unban')->withTrashed();
        Route::delete('/{user}', [AdminUserController::class, 'destroy'])->name('destroy')->withTrashed();
    });

    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/', [AdminReportController::class, 'index'])->name('index');
        Route::post('/{report}/resolve', [AdminReportController::class, 'resolve'])->name('resolve');
        Route::post('/{report}/dismiss', [AdminReportController::class, 'dismiss'])->name('dismiss');
    });

    Route::prefix('clans')->name('clans.')->group(function () {
        Route::get('/', [AdminClanController::class, 'index'])->name('index');
        Route::post('/{clan}/ban', [AdminClanController::class, 'ban'])->name('ban');
        Route::post('/{clan}/restore', [AdminClanController::class, 'restore'])->name('restore')->withTrashed();
        Route::delete('/{clan}', [AdminClanController::class, 'destroy'])->name('destroy')->withTrashed();
    });

    Route::prefix('posts')->name('posts.')->group(function () {
        Route::get('/', [AdminPostController::class, 'index'])->name('index');
        Route::post('/{post}/restore', [AdminPostController::class, 'restore'])->name('restore')->withTrashed();
        Route::delete('/{post}', [AdminPostController::class, 'destroy'])->name('destroy')->withTrashed();
    });
});

require __DIR__ . '/settings.php';
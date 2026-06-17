<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\ClanController as AdminClanController;
use App\Http\Controllers\ClanController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\FollowController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PlayerStatController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ReactionController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// ── Public ────────────────────────────────────────────────────────────────────
Route::get('/', fn() => inertia('Welcome'))->name('home');

// ── Authenticated ─────────────────────────────────────────────────────────────
Route::middleware(['auth', 'verified'])->group(function () {

    // Feed
    Route::get('/feed', [PostController::class, 'index'])->name('feed.index');

    // Posts
    Route::post('/posts', [PostController::class, 'store'])->name('posts.store');
    Route::delete('/posts/{post}', [PostController::class, 'destroy'])->name('posts.destroy');

    // Comments
    Route::post('/posts/{post}/comments', [CommentController::class, 'store'])->name('comments.store');
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');

    // Reactions
    Route::post('/posts/{post}/react', [ReactionController::class, 'toggle'])->name('reactions.toggle');

    // Search
    Route::get('/search', [SearchController::class, 'search'])->name('search');

    // Notifications
    Route::prefix('notifications')->name('notifications.')->group(function () {
        Route::get('/', [NotificationController::class, 'index'])->name('index');
        Route::post('/read-all', [NotificationController::class, 'markAllRead'])->name('read-all');
        Route::post('/{notification}/read', [NotificationController::class, 'markOneRead'])->name('read-one');
    });

    // User Profile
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

    // Follow / Unfollow
    Route::post('/users/{user}/follow', [FollowController::class, 'follow'])->name('users.follow');
    Route::delete('/users/{user}/follow', [FollowController::class, 'unfollow'])->name('users.unfollow');

    // Public User Profile (must be after /profile/edit to avoid conflict)
    Route::get('/u/{name}', [UserController::class, 'show'])->name('users.show');

    // Reports
    Route::prefix('report')->name('report.')->group(function () {
        Route::post('/post/{post}', [ReportController::class, 'reportPost'])->name('post');
        Route::post('/user/{user}', [ReportController::class, 'reportUser'])->name('user');
        Route::post('/clan/{clan}', [ReportController::class, 'reportClan'])->name('clan');
    });

    // Clans
    Route::prefix('clans')->name('clans.')->group(function () {
        Route::get('/create', [ClanController::class, 'create'])->name('create');
        Route::post('/', [ClanController::class, 'store'])->name('store');
        Route::get('/{clan:slug}', [ClanController::class, 'show'])->name('show');
        Route::patch('/{clan:slug}', [ClanController::class, 'update'])->name('update');
        Route::delete('/{clan:slug}', [ClanController::class, 'destroy'])->name('destroy');

        // Clan media
        Route::post('/{clan:slug}/avatar', [ClanController::class, 'updateAvatar'])->name('avatar');
        Route::post('/{clan:slug}/background-image', [ClanController::class, 'updateBackgroundImage'])->name('background-image');
        Route::patch('/{clan:slug}/background-music', [ClanController::class, 'updateBackgroundMusic'])->name('background-music');

        // Clan membership
        Route::post('/{clan:slug}/join', [ClanController::class, 'join'])->name('join');
        Route::delete('/{clan:slug}/leave', [ClanController::class, 'leave'])->name('leave');
        Route::delete('/{clan:slug}/kick/{user}', [ClanController::class, 'kick'])->name('kick');
        Route::patch('/{clan:slug}/role/{user}', [ClanController::class, 'changeRole'])->name('role');
    });

});

// ── Admin ─────────────────────────────────────────────────────────────────────
Route::middleware(['auth', 'verified', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Users
    Route::prefix('users')->name('users.')->group(function () {
        Route::get('/', [AdminUserController::class, 'index'])->name('index');
        Route::post('/{user}/ban', [AdminUserController::class, 'ban'])->name('ban');
        Route::post('/{user}/unban', [AdminUserController::class, 'unban'])->name('unban');
        Route::delete('/{user}', [AdminUserController::class, 'destroy'])->name('destroy');
    });

    // Reports
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/', [AdminReportController::class, 'index'])->name('index');
        Route::post('/{report}/resolve', [AdminReportController::class, 'resolve'])->name('resolve');
        Route::post('/{report}/dismiss', [AdminReportController::class, 'dismiss'])->name('dismiss');
    });

    // Clans
    Route::prefix('clans')->name('clans.')->group(function () {
        Route::get('/', [AdminClanController::class, 'index'])->name('index');
        Route::post('/{clan}/ban', [AdminClanController::class, 'ban'])->name('ban');
        Route::post('/{clan}/restore', [AdminClanController::class, 'restore'])->name('restore');
        Route::delete('/{clan}', [AdminClanController::class, 'destroy'])->name('destroy');
    });

});

require __DIR__.'/settings.php';
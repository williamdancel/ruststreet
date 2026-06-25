<?php
namespace App\Models;

use App\Enums\UserStatusEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'name', 'email', 'password',
        'avatar', 'background_image', 'background_music',
        'bio', 'status', 'is_admin','ruststreet_uid', 'must_change_password',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password'          => 'hashed',
        'is_admin'          => 'boolean',
        'status'            => UserStatusEnum::class,
        'must_change_password' => 'boolean',
    ];

    protected $appends = ['avatar_url', 'background_url'];

    // ── Profile ──────────────────────────────────────────
    public function profile(): HasOne
    {
        return $this->hasOne(UserProfile::class);
    }

    public function playerStat(): HasOne
    {
        return $this->hasOne(PlayerStat::class);
    }

    public function playerServers(): HasMany
    {
        return $this->hasMany(PlayerServer::class);
    }

    public function playerScreenshots(): HasMany
    {
        return $this->hasMany(PlayerScreenshot::class);
    }

    // ── Posts & Interactions ─────────────────────────────
    public function posts(): HasMany
    {
        return $this->hasMany(Post::class)->latest();
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function reactions(): HasMany
    {
        return $this->hasMany(Reaction::class);
    }

    // ── Clans ────────────────────────────────────────────
    public function ownedClans(): HasMany
    {
        return $this->hasMany(Clan::class, 'owner_id');
    }

    public function clanMemberships(): HasMany
    {
        return $this->hasMany(ClanMember::class);
    }

    public function clans(): BelongsToMany
    {
        return $this->belongsToMany(Clan::class, 'clan_members')
            ->withPivot('role', 'joined_at', 'left_at');
    }

    public function activeClans(): BelongsToMany
    {
        return $this->belongsToMany(Clan::class, 'clan_members')
            ->withPivot('role', 'joined_at', 'left_at')
            ->wherePivotNull('left_at');
    }

    public function pastClans(): BelongsToMany
    {
        return $this->belongsToMany(Clan::class, 'clan_members')
            ->withPivot('role', 'joined_at', 'left_at')
            ->wherePivotNotNull('left_at');
    }

    // ── Follows ──────────────────────────────────────────
    public function following(): HasMany
    {
        return $this->hasMany(Follow::class, 'follower_id');
    }

    public function followers(): HasMany
    {
        return $this->hasMany(Follow::class, 'following_id');
    }

    public function isFollowing(User $user): bool
    {
        return $this->following()->where('following_id', $user->id)->exists();
    }

    // ── Notifications ────────────────────────────────────
    public function appNotifications(): HasMany
    {
        return $this->hasMany(Notification::class)->latest('created_at');
    }

    public function unreadNotificationsCount(): int
    {
        return $this->appNotifications()->where('is_read', false)->count();
    }

    // ── Reports ──────────────────────────────────────────
    public function reports(): HasMany
    {
        return $this->hasMany(Report::class, 'reporter_id');
    }

    public function reportedByUsers()
    {
        return $this->morphMany(Report::class, 'reportable');
    }

    // ── Accessors ────────────────────────────────────────
    public function getAvatarUrlAttribute(): string
    {
        return $this->avatar
            ? asset('storage/' . $this->avatar)
            : asset('images/default-avatar.png');
    }

    public function getBackgroundUrlAttribute(): string
    {
        return $this->background_image
            ? asset('storage/' . $this->background_image)
            : asset('images/default-bg.png');
    }

    public function clanApplications(): HasMany
    {
        return $this->hasMany(ClanApplication::class);
    }
}
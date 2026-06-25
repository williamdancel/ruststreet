<?php
namespace App\Models;

use App\Enums\ClanStatusEnum;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Enums\RegionEnum;

class Clan extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'owner_id', 'name', 'slug', 'avatar', 'background_image', 'background_music',
        'description', 'discord', 'region', 'platforms', 'status',
    ];

    protected $casts = [
        'status'    => ClanStatusEnum::class,
        'region'    => RegionEnum::class,
        'platforms' => 'array',
    ];

    protected $appends = ['avatar_url', 'background_url'];

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function clanMembers(): HasMany
    {
        return $this->hasMany(ClanMember::class);
    }

    public function activeMembers(): HasMany
    {
        return $this->hasMany(ClanMember::class)->whereNull('left_at');
    }

    public function members(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'clan_members')
            ->withPivot('role', 'joined_at', 'left_at');
    }

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }

    public function reports()
    {
        return $this->morphMany(Report::class, 'reportable');
    }

    public function isOwner(User $user): bool
    {
        return $this->owner_id === $user->id;
    }

    public function getMemberRole(User $user): ?string
    {
        $role = $this->clanMembers()
            ->where('user_id', $user->id)
            ->whereNull('left_at')
            ->value('role');

        return $role instanceof \App\Enums\ClanRoleEnum ? $role->value : $role;
    }

    public function getAvatarUrlAttribute(): string
    {
        return $this->avatar
            ? asset('storage/' . $this->avatar)
            : asset('images/default-clan-avatar.png');
    }

    public function getBackgroundUrlAttribute(): string
    {
        return $this->background_image
            ? asset('storage/' . $this->background_image)
            : asset('images/default-bg.png');
    }
    
    public function applications(): HasMany
    {
        return $this->hasMany(ClanApplication::class);
    }

    public function pendingApplications(): HasMany
    {
        return $this->hasMany(ClanApplication::class)->where('status', 'pending');
    }
}
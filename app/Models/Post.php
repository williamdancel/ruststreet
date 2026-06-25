<?php
namespace App\Models;

use App\Enums\PostTypeEnum;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Enums\PostVisibilityEnum;

class Post extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id', 'clan_id', 'type', 'visibility', 'content',
        'media_path', 'youtube_url', 'reactions_count', 'comments_count',
    ];

    protected $casts = [
        'type'            => PostTypeEnum::class,
        'visibility'      => PostVisibilityEnum::class,
        'reactions_count' => 'integer',
        'comments_count'  => 'integer',
    ];

    protected $appends = ['media_url', 'youtube_embed_url'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function clan(): BelongsTo
    {
        return $this->belongsTo(Clan::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class)->latest();
    }

    public function reactions(): HasMany
    {
        return $this->hasMany(Reaction::class);
    }

    public function reports()
    {
        return $this->morphMany(Report::class, 'reportable');
    }

    public function userReaction(int $userId): ?Reaction
    {
        return $this->reactions()->where('user_id', $userId)->first();
    }

    public function getMediaUrlAttribute(): ?string
    {
        return $this->media_path ? asset('storage/' . $this->media_path) : null;
    }

    public function getYoutubeEmbedUrlAttribute(): ?string
    {
        if (!$this->youtube_url) return null;

        preg_match('/(?:youtube\.com\/watch\?v=|youtu\.be\/)([\w-]{11})/', $this->youtube_url, $matches);

        return isset($matches[1])
            ? 'https://www.youtube.com/embed/' . $matches[1]
            : null;
    }
}
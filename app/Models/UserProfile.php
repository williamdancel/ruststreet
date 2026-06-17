<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserProfile extends Model
{
    protected $fillable = [
        'user_id', 'display_name', 'location', 'game_tag',
        'roles', 'total_posts', 'total_followers', 'total_following',
        'discord', 'youtube', 'steam',
    ];

    protected $casts = [
        'roles' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
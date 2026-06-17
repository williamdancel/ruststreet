<?php
namespace App\Models;

use App\Enums\ReactionTypeEnum;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reaction extends Model
{
    public $timestamps = false;

    protected $fillable = ['post_id', 'user_id', 'type'];

    protected $casts = [
        'type'       => ReactionTypeEnum::class,
        'created_at' => 'datetime',
    ];

    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
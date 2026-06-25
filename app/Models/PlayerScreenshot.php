<?php
namespace App\Models;

use App\Enums\ScreenshotTypeEnum;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PlayerScreenshot extends Model
{
    protected $fillable = ['user_id', 'type', 'path', 'caption'];

    protected $casts = [
        'type' => ScreenshotTypeEnum::class,
    ];

    protected $appends = ['url'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getUrlAttribute(): string
    {
        return asset('storage/' . $this->path);
    }
}
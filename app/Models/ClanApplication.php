<?php
namespace App\Models;

use App\Enums\ApplicationStatusEnum;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ClanApplication extends Model
{
    protected $fillable = [
        'clan_id', 'user_id', 'message',
        'status', 'reviewed_by', 'reviewed_at',
    ];

    protected $casts = [
        'status'      => ApplicationStatusEnum::class,
        'reviewed_at' => 'datetime',
    ];

    public function clan(): BelongsTo
    {
        return $this->belongsTo(Clan::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function isPending(): bool
    {
        return $this->status === ApplicationStatusEnum::Pending;
    }
}
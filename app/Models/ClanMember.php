<?php
namespace App\Models;

use App\Enums\ClanRoleEnum;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ClanMember extends Model
{
    public $timestamps = false;

    protected $fillable = ['clan_id', 'user_id', 'role', 'joined_at', 'left_at'];

    protected $casts = [
        'role'      => ClanRoleEnum::class,
        'joined_at' => 'datetime',
        'left_at'   => 'datetime',
    ];

    public function clan(): BelongsTo
    {
        return $this->belongsTo(Clan::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function isActive(): bool
    {
        return $this->left_at === null;
    }
}
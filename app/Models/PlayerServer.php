<?php
namespace App\Models;

use App\Enums\RegionEnum;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PlayerServer extends Model
{
    protected $fillable = ['user_id', 'server_name', 'region'];

    protected $casts = [
        'region' => RegionEnum::class,
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
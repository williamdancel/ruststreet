<?php
namespace App\Models;

use App\Enums\FavoriteWeaponEnum;
use App\Enums\HoursPlayedEnum;
use App\Enums\GroupPreferenceEnum;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Enums\FavoriteMonumentEnum;

class PlayerStat extends Model
{
    protected $fillable = [
        'user_id', 'hours_played', 'group_preference', 'favorite_weapon', 'favorite_monument',
        'skill_raider', 'skill_pvp', 'skill_node_farmer', 'skill_tea_farmer', 'skill_fish_farmer',
        'skill_monument_knowledge', 'skill_components_farmer', 'skill_electrician', 'skill_base_build',
        'skill_base_automation', 'skill_minicopter_pilot', 'skill_scrap_heli_pilot',
        'skill_attack_heli_pilot', 'skill_fertilizer_farmer', 'skill_car_enthusiast',
        'skill_boat_builder', 'skill_scrap_gambler',
    ];

    protected $casts = [
        'hours_played'      => HoursPlayedEnum::class,
        'group_preference'  => GroupPreferenceEnum::class,
        'favorite_weapon'   => FavoriteWeaponEnum::class,
        'favorite_monument' => FavoriteMonumentEnum::class,
    ];

    // Skill columns for easy iteration in views
    public static array $skillColumns = [
        'skill_raider'              => 'Raider',
        'skill_pvp'                 => 'PVP',
        'skill_node_farmer'         => 'Node Farmer',
        'skill_tea_farmer'          => 'Tea Farmer',
        'skill_fish_farmer'         => 'Fish Farmer',
        'skill_monument_knowledge'  => 'Monument Knowledge',
        'skill_components_farmer'   => 'Components Farmer',
        'skill_electrician'         => 'Electrician',
        'skill_base_build'          => 'Base Builder',
        'skill_base_automation'     => 'Base Automation',
        'skill_minicopter_pilot'    => 'Minicopter Pilot',
        'skill_scrap_heli_pilot'    => 'Scrap Heli Pilot',
        'skill_attack_heli_pilot'   => 'Attack Heli Pilot',
        'skill_fertilizer_farmer'   => 'Fertilizer Farmer',
        'skill_car_enthusiast'      => 'Car Enthusiast',
        'skill_boat_builder'        => 'Boat Builder',
        'skill_scrap_gambler'       => 'Scrap Gambler',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
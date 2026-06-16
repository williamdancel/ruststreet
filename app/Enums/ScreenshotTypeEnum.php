<?php
namespace App\Enums;

enum ScreenshotTypeEnum: string
{
    case BaseBuild = 'base_build';
    case PvpStats  = 'pvp_stats';
    case General   = 'general';
    case PlayerModel = 'player_model';

    public function label(): string
    {
        return match($this) {
            self::BaseBuild => 'Base Build',
            self::PvpStats  => 'PVP Stats',
            self::General   => 'General',
            self::PlayerModel   => 'Player Model',
        };
    }
}
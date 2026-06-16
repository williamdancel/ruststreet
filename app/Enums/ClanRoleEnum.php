<?php
namespace App\Enums;

enum ClanRoleEnum: string
{
    case LEADER    = 'leader';
    case CAPTAIN   = 'captain';
    case VETERAN   = 'veteran';
    case SOLDIER   = 'soldier';
    case RECRUIT   = 'recruit';

    public function label(): string
    {
        return match($this) {
            self::LEADER  => 'Clan Leader',
            self::CAPTAIN => 'Captain',
            self::VETERAN => 'Veteran',
            self::SOLDIER => 'Soldier',
            self::RECRUIT => 'Recruit',
        };
    }

    public function rankLevel(): int
    {
        return match($this) {
            self::LEADER  => 5,
            self::CAPTAIN => 4,
            self::VETERAN => 3,
            self::SOLDIER => 2,
            self::RECRUIT => 1,
        };
    }

    public function icon(): string
    {
        return match($this) {
            self::LEADER  => '⭐',
            self::CAPTAIN => '🔱',
            self::VETERAN => '⚔️',
            self::SOLDIER => '🎯',
            self::RECRUIT => '🪖',
        };
    }
}
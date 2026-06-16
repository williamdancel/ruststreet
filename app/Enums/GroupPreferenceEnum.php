<?php
namespace App\Enums;

enum GroupPreferenceEnum: string
{
    case Solo  = 'solo';
    case Duo   = 'duo';
    case Trio  = 'trio';
    case quad  = 'quad';
    case Group = 'group';
    case Zerg = 'zerg';
    case Any   = 'any';

    public function label(): string
    {
        return match($this) {
            self::Solo  => 'Solo',
            self::Duo   => 'Duo',
            self::Trio  => 'Trio',
            self::Quad  => 'Quad',
            self::Group => 'Group (5 - 15)',
            self::Zerg => 'Zerg (16 - 40+)',
            self::Any   => 'Any',
        };
    }
}
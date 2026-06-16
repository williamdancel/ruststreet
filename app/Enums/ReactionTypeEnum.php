<?php
namespace App\Enums;

enum ReactionTypeEnum: string
{
    case Like  = 'like';
    case Hype  = 'hype';
    case GG    = 'gg';
    case Rip   = 'rip';

    public function label(): string
    {
        return match($this) {
            self::Like => 'Like',
            self::Hype => 'Hype',
            self::GG   => 'GG',
            self::Rip  => 'RIP',
        };
    }

    public function emoji(): string
    {
        return match($this) {
            self::Like => '👍',
            self::Hype => '🔥',
            self::GG   => '🎉',
            self::Rip  => '💀',
        };
    }
}
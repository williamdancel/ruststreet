<?php
namespace App\Enums;

enum PostTypeEnum: string
{
    case Experience     = 'experience';
    case Recruiting     = 'recruiting';
    case LookingForClan = 'looking_for_clan';
    case General        = 'general';

    public function label(): string
    {
        return match($this) {
            self::Experience     => 'Experience',
            self::Recruiting     => 'Recruiting',
            self::LookingForClan => 'Looking for Clan',
            self::General        => 'General',
        };
    }
}
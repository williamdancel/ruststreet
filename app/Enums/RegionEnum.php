<?php

namespace App\Enums;

enum RegionEnum: string
{
    case NA  = 'NA';
    case EU  = 'EU';
    case SEA = 'SEA';
    case AU  = 'AU';
    case SA  = 'SA';
    case AF  = 'AF';

    public function label(): string
    {
        return match($this) {
            self::NA  => 'North America',
            self::EU  => 'Europe',
            self::SEA => 'South East Asia',
            self::AU  => 'Oceania (AU)',
            self::SA  => 'South America',
            self::AF  => 'Africa',
        };
    }

    public function flagEmoji(): string
    {
        return match($this) {
            self::NA  => 'NA',
            self::EU  => 'EU',
            self::SEA => 'SEA',
            self::AU  => 'AU',
            self::SA  => 'SA', 
            self::AF  => 'AF',
        };
    }

    public static function options(): array
    {
        return array_reduce(self::cases(), function ($carry, $case) {
            $carry[$case->value] = $case->label();
            return $carry;
        }, []);
    }
}
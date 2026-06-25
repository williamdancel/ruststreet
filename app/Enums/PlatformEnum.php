<?php
namespace App\Enums;

enum PlatformEnum: string
{
    case PC   = 'pc';
    case Xbox = 'xbox';
    case PS5  = 'ps5';

    public function label(): string
    {
        return match($this) {
            self::PC   => 'PC',
            self::Xbox => 'Xbox',
            self::PS5  => 'PS5',
        };
    }
}
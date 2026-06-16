<?php
namespace App\Enums;

enum UserStatusEnum: string
{
    case Active  = 'active';
    case Banned  = 'banned';
    case Inactive = 'inactive';

    public function label(): string
    {
        return match($this) {
            self::Active   => 'Active',
            self::Banned   => 'Banned',
            self::Inactive => 'Inactive',
        };
    }
}
<?php
namespace App\Enums;

enum PostVisibilityEnum: string
{
    case Global    = 'global';
    case Followers = 'followers';

    public function label(): string
    {
        return match($this) {
            self::Global    => 'Everyone',
            self::Followers => 'Followers Only',
        };
    }
}
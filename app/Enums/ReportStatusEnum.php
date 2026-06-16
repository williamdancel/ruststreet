<?php
namespace App\Enums;

enum ReportStatusEnum: string
{
    case Pending  = 'pending';
    case Reviewed = 'reviewed';
    case Resolved = 'resolved';
    case Dismissed = 'dismissed';

    public function label(): string
    {
        return match($this) {
            self::Pending   => 'Pending',
            self::Reviewed  => 'Reviewed',
            self::Resolved  => 'Resolved',
            self::Dismissed => 'Dismissed',
        };
    }
}
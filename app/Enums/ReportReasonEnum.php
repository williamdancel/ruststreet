<?php
namespace App\Enums;

enum ReportReasonEnum: string
{
    case InappropriateContent = 'inappropriate_content';
    case Harassment           = 'harassment';
    case Spam                 = 'spam';
    case HateSpeech           = 'hate_speech';
    case FakeProfile          = 'fake_profile';
    case Other                = 'other';

    public function label(): string
    {
        return match($this) {
            self::InappropriateContent => 'Inappropriate Content',
            self::Harassment           => 'Harassment',
            self::Spam                 => 'Spam',
            self::HateSpeech           => 'Hate Speech',
            self::FakeProfile          => 'Fake Profile',
            self::Other                => 'Other',
        };
    }
}
<?php
namespace App\Enums;

enum NotificationTypeEnum: string
{
    case FollowedYou      = 'followed_you';
    case ReactedToPost    = 'reacted_to_post';
    case CommentedOnPost  = 'commented_on_post';
    case JoinedClan       = 'joined_clan';
    case InvitedToClan    = 'invited_to_clan';
    case PostInClan       = 'post_in_clan';

    public function label(): string
    {
        return match($this) {
            self::FollowedYou     => 'followed you',
            self::ReactedToPost   => 'reacted to your post',
            self::CommentedOnPost => 'commented on your post',
            self::JoinedClan      => 'joined your clan',
            self::InvitedToClan   => 'invited you to a clan',
            self::PostInClan      => 'posted in your clan',
        };
    }
}
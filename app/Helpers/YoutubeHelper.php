<?php
namespace App\Helpers;

class YoutubeHelper
{
    public static function toEmbedUrl(string $url): ?string
    {
        preg_match(
            '/(?:youtube\.com\/watch\?v=|youtu\.be\/)([\w\-]{11})/',
            $url,
            $matches
        );

        if (!isset($matches[1])) return null;

        return 'https://www.youtube.com/embed/' . $matches[1] . '?autoplay=1&loop=1&playlist=' . $matches[1];
    }

    public static function getThumbnail(string $url): ?string
    {
        preg_match(
            '/(?:youtube\.com\/watch\?v=|youtu\.be\/)([\w\-]{11})/',
            $url,
            $matches
        );

        if (!isset($matches[1])) return null;

        return 'https://img.youtube.com/vi/' . $matches[1] . '/hqdefault.jpg';
    }
}
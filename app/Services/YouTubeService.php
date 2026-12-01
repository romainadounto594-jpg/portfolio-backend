<?php

namespace App\Services;

class YouTubeService
{
    /**
     * Extract an 11-character YouTube video ID from standard, short, shorts, or embed URLs.
     * Rejects arbitrary HTML/iframe input.
     */
    public static function extractVideoId(?string $url): ?string
    {
        if (!$url) {
            return null;
        }

        $trimmed = trim($url);

        // Reject anything resembling HTML/iframe tags
        if (str_contains($trimmed, '<') || str_contains($trimmed, '>')) {
            return null;
        }

        $parsed = parse_url($trimmed);
        if (!$parsed || empty($parsed['host'])) {
            return null;
        }

        $host = strtolower($parsed['host']);
        $host = preg_replace('/^www\./', '', $host);
        $host = preg_replace('/^m\./', '', $host);

        $allowedHosts = ['youtube.com', 'youtu.be', 'youtube-nocookie.com'];
        if (!in_array($host, $allowedHosts, true)) {
            return null;
        }

        $path = $parsed['path'] ?? '';
        $videoId = null;

        if ($host === 'youtu.be') {
            $segments = array_values(array_filter(explode('/', $path)));
            $videoId = $segments[0] ?? null;
        } else {
            // /watch?v=VIDEO_ID
            if (isset($parsed['query'])) {
                parse_str($parsed['query'], $query);
                if (!empty($query['v']) && is_string($query['v'])) {
                    $videoId = $query['v'];
                }
            }

            // /shorts/VIDEO_ID or /embed/VIDEO_ID or /v/VIDEO_ID or /live/VIDEO_ID
            if (!$videoId && preg_match('#^/(shorts|embed|v|live)/([a-zA-Z0-9_-]{11})#', $path, $matches)) {
                $videoId = $matches[2];
            }
        }

        if ($videoId && preg_match('/^[a-zA-Z0-9_-]{11}$/', $videoId)) {
            return $videoId;
        }

        return null;
    }

    public static function embedUrl(string $videoId): string
    {
        return "https://www.youtube.com/embed/{$videoId}?rel=0&modestbranding=1";
    }

    public static function defaultThumbnailUrl(string $videoId): string
    {
        return "https://img.youtube.com/vi/{$videoId}/hqdefault.jpg";
    }
}

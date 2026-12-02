<?php

namespace App\Support;

use DOMDocument;

class YouTubeVideo
{
    public static function embedUrl(string $input, bool $privacyEnhanced = false): ?string
    {
        $url = trim($input);

        if (preg_match('~^<iframe(?:\s|>)~i', $url)) {
            $document = new DOMDocument();
            $document->loadHTML($url, LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);
            $frames = $document->getElementsByTagName('iframe');
            if ($frames->length !== 1) {
                return null;
            }

            $url = trim($frames->item(0)->getAttribute('src'));
        }

        $parts = parse_url($url);
        if (!isset($parts['host']) || !in_array(strtolower($parts['scheme'] ?? 'https'), ['http', 'https'], true)
            || isset($parts['user']) || isset($parts['pass'])) {
            return null;
        }

        $host = strtolower($parts['host']);
        $path = trim($parts['path'] ?? '', '/');
        $videoId = null;
        $embedQuery = '';
        $useNoCookie = $privacyEnhanced || in_array($host, ['youtube-nocookie.com', 'www.youtube-nocookie.com'], true);

        if (in_array($host, ['youtube.com', 'www.youtube.com', 'm.youtube.com', 'youtube-nocookie.com', 'www.youtube-nocookie.com'], true)) {
            if (preg_match('~^(embed|shorts)/([A-Za-z0-9_-]{11})$~D', $path, $matches)) {
                $videoId = $matches[2];
                if ($matches[1] === 'embed' && !empty($parts['query'])) {
                    $embedQuery = '?' . $parts['query'];
                }
            } elseif ($path === 'watch') {
                parse_str($parts['query'] ?? '', $query);
                $videoId = $query['v'] ?? null;
            }
        } elseif (in_array($host, ['youtu.be', 'www.youtu.be'], true)) {
            $videoId = $path;
        }

        if (!is_string($videoId) || !preg_match('/^[A-Za-z0-9_-]{11}$/D', $videoId)) {
            return null;
        }

        $embedHost = $useNoCookie ? 'www.youtube-nocookie.com' : 'www.youtube.com';

        return 'https://' . $embedHost . '/embed/' . $videoId . $embedQuery;
    }
}

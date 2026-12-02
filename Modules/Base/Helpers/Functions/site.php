<?php

function site_t(string $message, array $parameters = []): string
{
    return app('translator')->get($message, $parameters, app()->getLocale(), false);
}

function site_route_is(string ...$patterns): bool
{
    $englishPatterns = array_map(static function (string $pattern): string {
        return 'en.' . $pattern;
    }, $patterns);

    return request()->routeIs(...array_merge($patterns, $englishPatterns));
}

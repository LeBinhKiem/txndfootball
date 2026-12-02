<?php

namespace App\Support;

use Closure;
use Illuminate\Routing\Route as LaravelRoute;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

class SiteLocale
{
    public static function routes(Closure $routes): void
    {
        Route::middleware('site.locale')->group($routes);
        Route::prefix('en')->name('en.')->middleware('site.locale')->group($routes);
    }

    public static function formatRoutePath(string $path, ?LaravelRoute $route): string
    {
        if (!$route || !request()->routeIs('en.*') || Str::startsWith((string) $route->getName(), 'en.')
            || !in_array('site.locale', $route->middleware(), true)) {
            return $path;
        }

        return '/en' . ($path === '/' ? '' : $path);
    }

    public static function url(string $locale, ?string $url = null): string
    {
        $root = request()->root();
        $relative = substr($url ?? request()->fullUrl(), strlen($root));
        [$path, $query] = array_pad(explode('?', $relative, 2), 2, null);
        $path = preg_replace('~^/en(?=/|$)~', '', rtrim($path, '/'));

        return $root . ($locale === 'en' ? '/en' : '') . $path . ($query !== null ? '?' . $query : '');
    }
}

<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SetSiteLocale
{
    public function handle(Request $request, Closure $next)
    {
        $previous = app()->getLocale();
        $locale = $request->routeIs('en.*') ? 'en' : 'vi';
        app()->setLocale($locale);

        try {
            $response = $next($request);
            $response->headers->set('Content-Language', $locale);
            return $response;
        } finally {
            app()->setLocale($previous);
        }
    }
}

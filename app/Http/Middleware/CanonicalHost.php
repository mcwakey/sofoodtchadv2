<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CanonicalHost
{
    public function handle(Request $request, Closure $next): Response
    {
        if (app()->environment('production') && str_starts_with(strtolower($request->getHost()), 'www.')) {
            $target = rtrim(config('app.canonical_url'), '/').'/'.ltrim($request->getRequestUri(), '/');

            return redirect()->away($target, 301);
        }

        return $next($request);
    }
}

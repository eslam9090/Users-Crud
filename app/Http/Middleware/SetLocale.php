<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $fromQuery = $request->query('lang');
        $supported = ['en', 'ar'];

        if ($fromQuery && in_array($fromQuery, $supported, true)) {
            session(['locale' => $fromQuery]);
            cookie()->queue(cookie('locale', $fromQuery, 60 * 24 * 365)); // 1 year
            app()->setLocale($fromQuery);
        } else {
            $stored = session('locale') ?: $request->cookie('locale') ?: config('app.locale');
            app()->setLocale(in_array($stored, $supported, true) ? $stored : config('app.locale'));
        }

        return $next($request);
    }
}

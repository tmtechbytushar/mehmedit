<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Public pages carry their language in the URL; account pages remember the last one used. */
class SetLocale
{
    public function handle(Request $request, Closure $next, ?string $locale = null): Response
    {
        if ($locale !== null) {
            if ($request->session()->get('locale') !== $locale) {
                $request->session()->put('locale', $locale);
            }
        } else {
            $locale = $request->session()->get('locale');
        }

        app()->setLocale(in_array($locale, config('app.locales'), true) ? $locale : config('app.locale'));

        return $next($request);
    }
}

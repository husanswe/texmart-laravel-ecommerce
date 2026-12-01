<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Picks the language for an API request: `?lang=` first (easy to see in logs
 * and to cache on), then the Accept-Language header, then Uzbek.
 *
 * The frontend sends both. Translatable model attributes and __() messages
 * then come back in this language.
 */
class SetLocale
{
    public const SUPPORTED = ['uz', 'ru', 'en'];

    public const DEFAULT = 'uz';

    public function handle(Request $request, Closure $next): Response
    {
        app()->setLocale($this->resolve($request));

        return $next($request);
    }

    private function resolve(Request $request): string
    {
        $fromQuery = strtolower((string) $request->query('lang', ''));
        if (in_array($fromQuery, self::SUPPORTED, true)) {
            return $fromQuery;
        }

        // e.g. "ru", "ru-RU,ru;q=0.9,en;q=0.8"
        foreach (explode(',', (string) $request->header('Accept-Language', '')) as $part) {
            $code = strtolower(substr(trim(explode(';', $part)[0]), 0, 2));
            if (in_array($code, self::SUPPORTED, true)) {
                return $code;
            }
        }

        return self::DEFAULT;
    }
}

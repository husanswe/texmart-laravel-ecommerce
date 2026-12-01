<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Pins the Filament admin to Uzbek.
 *
 * Translatable fields read and write the current locale. If the admin ran in
 * the app's default locale, editing a product would write Uzbek text into the
 * wrong translation, so admin edits always target `uz`.
 */
class AdminLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        app()->setLocale('uz');

        return $next($request);
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Attribute;
use App\Http\Resources\AttributeResource;
use App\Http\Middleware\SetLocale;
use Illuminate\Support\Facades\Cache;


class FilterController extends Controller
{
    /**
     * The cached payload holds translated attribute names and values, so each
     * language gets its own entry — one shared key would serve whichever
     * language filled it first to everyone for an hour.
     */
    public static function cacheKey(string $locale): string
    {
        return "filters.options.{$locale}";
    }

    public static function forgetCache(): void
    {
        foreach (SetLocale::SUPPORTED as $locale) {
            Cache::forget(self::cacheKey($locale));
        }
    }

    public function index()
    {
        return Cache::remember(self::cacheKey(app()->getLocale()), 3600, function () {
            $attributes = Attribute::with('attributeValue')->get();
            
            return AttributeResource::collection($attributes)->resolve();
        });
    }
}

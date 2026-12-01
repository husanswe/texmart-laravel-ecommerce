<?php

namespace Database\Seeders;

use App\Models\Attribute;
use App\Models\AttributeValue;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Database\Seeder;

/**
 * Applies the Russian and English content in database/data/ to existing rows.
 *
 * Safe to run on a live database, and safe to run more than once: rows are
 * matched by slug (or SKU for variants), only the listed translations are
 * written, and existing Uzbek text is kept unless the data file gives a
 * replacement. Anything in the data that matches no row is reported, not
 * silently skipped.
 *
 *   php artisan db:seed --class=TranslationSeeder --force
 */
class TranslationSeeder extends Seeder
{
    private array $missing = [];

    public function run(): void
    {
        $data = require database_path('data/content_translations.php');
        $descriptions = require database_path('data/product_descriptions.php');

        $counts = [
            'categories' => $this->bySlug(Category::class, $data['categories'], fn (Category $c, array $t) => $this->apply($c, 'name', $t)),
            'attributes' => $this->bySlug(Attribute::class, $data['attributes'], function (Attribute $a, array $t) {
                $this->apply($a, 'name', $t['name']);
                if (isset($t['unit'])) {
                    $this->apply($a, 'unit', $t['unit']);
                }
            }),
            'attribute values' => $this->attributeValues($data['attribute_values'], $data['value_units']),
            'product names' => $this->bySlug(Product::class, $data['product_names'], fn (Product $p, array $t) => $this->apply($p, 'name', $t)),
            'product descriptions' => $this->bySlug(Product::class, $descriptions, fn (Product $p, array $t) => $this->apply($p, 'description', $t)),
            'variants' => $this->variants($data['variants']),
        ];

        foreach ($counts as $what => $n) {
            $this->command?->info("Translated {$n} {$what}.");
        }
        foreach ($this->missing as $line) {
            $this->command?->warn("No match: {$line}");
        }
    }

    /** @param class-string<\Illuminate\Database\Eloquent\Model> $model */
    private function bySlug(string $model, array $entries, callable $applyTo): int
    {
        $rows = $model::whereIn('slug', array_keys($entries))->get()->keyBy('slug');
        $done = 0;

        foreach ($entries as $slug => $translations) {
            $row = $rows->get($slug);
            if (! $row) {
                $this->missing[] = class_basename($model)." slug '{$slug}'";

                continue;
            }
            $applyTo($row, $translations);
            $row->save();
            $done++;
        }

        return $done;
    }

    private function variants(array $entries): int
    {
        $rows = ProductVariant::whereIn('sku', array_keys($entries))->get()->keyBy('sku');
        $done = 0;

        foreach ($entries as $sku => $translations) {
            $row = $rows->get($sku);
            if (! $row) {
                $this->missing[] = "ProductVariant sku '{$sku}'";

                continue;
            }
            $this->apply($row, 'name', $translations);
            $row->save();
            $done++;
        }

        return $done;
    }

    /**
     * Colours are matched by their English text. Measured values like "322 L"
     * or "700 W" get their unit translated by pattern, so every size need not
     * be listed. Plain numbers ("8", "256") and codes ("4K", "OLED") read the
     * same in every language and are left alone.
     */
    private function attributeValues(array $words, array $units): int
    {
        $done = 0;
        $pattern = '/^([\d.,]+)\s*('.implode('|', array_map('preg_quote', array_keys($units))).')$/u';

        foreach (AttributeValue::all() as $row) {
            // Match on English once it exists, so a re-run still finds rows whose uz was replaced.
            $source = $row->getTranslation('value', 'en', false) ?: $row->getTranslation('value', 'uz', false);

            if (isset($words[$source])) {
                $this->apply($row, 'value', $words[$source]);
            } elseif (preg_match($pattern, (string) $source, $m)) {
                $translations = [];
                foreach ($units[$m[2]] as $locale => $unit) {
                    $translations[$locale] = "{$m[1]} {$unit}";
                }
                $this->apply($row, 'value', $translations);
            } else {
                continue;
            }

            $row->save();
            $done++;
        }

        return $done;
    }

    private function apply($model, string $attribute, array $translations): void
    {
        foreach ($translations as $locale => $text) {
            $model->setTranslation($attribute, $locale, $text);
        }
    }
}

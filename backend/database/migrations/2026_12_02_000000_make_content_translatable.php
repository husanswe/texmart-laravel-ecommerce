<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Turns the store's content columns into spatie/laravel-translatable JSON
 * columns, without losing data.
 *
 * Every existing value becomes the `uz` translation: "Smartfonlar" becomes
 * {"uz":"Smartfonlar"}. Russian and English are added afterwards by
 * TranslationSeeder, which is safe to run on a live database.
 *
 * The unique indexes on categories.name and products.name are dropped:
 * uniqueness of a JSON blob is meaningless (slug is the real unique key), and
 * MySQL cannot index a TEXT column without a prefix length anyway.
 */
return new class extends Migration
{
    /** table => translatable columns */
    private const COLUMNS = [
        'categories' => ['name'],
        'products' => ['name', 'description'],
        'product_variants' => ['name'],
        'attributes' => ['name', 'unit'],
        'attribute_values' => ['value'],
    ];

    public function up(): void
    {
        Schema::table('categories', fn (Blueprint $t) => $t->dropUnique('categories_name_unique'));
        Schema::table('products', fn (Blueprint $t) => $t->dropUnique('products_name_unique'));

        foreach (self::COLUMNS as $table => $columns) {
            Schema::table($table, function (Blueprint $t) use ($table, $columns) {
                foreach ($columns as $column) {
                    $nullable = $table === 'attributes' && $column === 'unit';
                    $nullable ? $t->text($column)->nullable()->change() : $t->text($column)->change();
                }
            });

            foreach (DB::table($table)->get(['id', ...$columns]) as $row) {
                $update = [];
                foreach ($columns as $column) {
                    $value = $row->{$column};
                    if ($value === null || $this->isTranslationJson($value)) {
                        continue; // null stays null; already-converted rows are left alone
                    }
                    $update[$column] = json_encode(['uz' => $value], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
                }
                if ($update) {
                    DB::table($table)->where('id', $row->id)->update($update);
                }
            }
        }
    }

    public function down(): void
    {
        foreach (self::COLUMNS as $table => $columns) {
            // Keep the Uzbek text (or whatever translation exists) as the plain value.
            foreach (DB::table($table)->get(['id', ...$columns]) as $row) {
                $update = [];
                foreach ($columns as $column) {
                    $value = $row->{$column};
                    if ($value !== null && $this->isTranslationJson($value)) {
                        $translations = json_decode($value, true);
                        $update[$column] = $translations['uz'] ?? reset($translations) ?: '';
                    }
                }
                if ($update) {
                    DB::table($table)->where('id', $row->id)->update($update);
                }
            }

            Schema::table($table, function (Blueprint $t) use ($table, $columns) {
                foreach ($columns as $column) {
                    if ($table === 'products' && $column === 'description') {
                        continue; // was already TEXT
                    }
                    $nullable = $table === 'attributes' && $column === 'unit';
                    $nullable ? $t->string($column)->nullable()->change() : $t->string($column)->change();
                }
            });
        }

        Schema::table('categories', fn (Blueprint $t) => $t->unique('name'));
        Schema::table('products', fn (Blueprint $t) => $t->unique('name'));
    }

    private function isTranslationJson(string $value): bool
    {
        if (! str_starts_with(ltrim($value), '{')) {
            return false;
        }
        $decoded = json_decode($value, true);

        return is_array($decoded) && $decoded !== [] && ! array_is_list($decoded);
    }
};

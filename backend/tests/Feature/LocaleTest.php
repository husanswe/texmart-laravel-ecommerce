<?php

use App\Models\Attribute;
use App\Models\AttributeValue;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Support\Facades\Cache;

/** A client that sends no language. The test client otherwise adds Symfony's default "Accept-Language: en-us". */
const NO_LANGUAGE = ['Accept-Language' => ''];

function translatedCategory(): Category
{
    return Category::factory()->create([
        'slug' => 'smartfonlar',
        'name' => ['uz' => 'Smartfonlar', 'ru' => 'Смартфоны', 'en' => 'Smartphones'],
    ]);
}

it('returns content in the language asked for with ?lang', function (string $lang, string $expected) {
    translatedCategory();

    $this->getJson("/api/v1/categories/smartfonlar?lang={$lang}")
        ->assertOk()
        ->assertJsonPath('data.name', $expected);
})->with([
    'uzbek' => ['uz', 'Smartfonlar'],
    'russian' => ['ru', 'Смартфоны'],
    'english' => ['en', 'Smartphones'],
]);

it('reads the language from Accept-Language when there is no ?lang', function () {
    translatedCategory();

    $this->getJson('/api/v1/categories/smartfonlar', ['Accept-Language' => 'ru-RU,ru;q=0.9,en;q=0.8'])
        ->assertJsonPath('data.name', 'Смартфоны');
});

it('prefers ?lang over Accept-Language', function () {
    translatedCategory();

    $this->getJson('/api/v1/categories/smartfonlar?lang=en', ['Accept-Language' => 'ru'])
        ->assertJsonPath('data.name', 'Smartphones');
});

it('defaults to Uzbek, and ignores languages it does not support', function () {
    translatedCategory();

    $this->getJson('/api/v1/categories/smartfonlar', NO_LANGUAGE)->assertJsonPath('data.name', 'Smartfonlar');
    $this->getJson('/api/v1/categories/smartfonlar?lang=de', ['Accept-Language' => 'fr'])
        ->assertJsonPath('data.name', 'Smartfonlar');
});

it('falls back to Uzbek when a translation is missing', function () {
    Category::factory()->create(['slug' => 'faqat-uz', 'name' => ['uz' => 'Faqat o\'zbekcha']]);

    $this->getJson('/api/v1/categories/faqat-uz?lang=en')
        ->assertJsonPath('data.name', 'Faqat o\'zbekcha');
});

it('translates product name, description and variant names', function () {
    $product = Product::factory()->create([
        'slug' => 'dazmol-test',
        'name' => ['uz' => 'Dazmol Test', 'ru' => 'Утюг Test', 'en' => 'Test Iron'],
        'description' => ['uz' => 'Tavsif', 'ru' => 'Описание', 'en' => 'Description'],
    ]);
    ProductVariant::factory()->create([
        'product_id' => $product->id,
        'name' => ['uz' => 'Ko\'k', 'ru' => 'Синий', 'en' => 'Blue'],
    ]);

    $this->getJson('/api/v1/products/dazmol-test?lang=ru')
        ->assertOk()
        ->assertJsonPath('data.name', 'Утюг Test')
        ->assertJsonPath('data.description', 'Описание')
        ->assertJsonPath('data.productVariant.0.name', 'Синий');
});

it('translates API messages', function () {
    $variant = ProductVariant::factory()->create(['stock' => 5]);

    $this->postJson('/api/v1/cart/items?lang=en', ['product_variant_id' => $variant->id, 'quantity' => 1])
        ->assertOk()
        ->assertJsonPath('message', 'Product added to cart');

    $this->postJson('/api/v1/cart/items?lang=ru', ['product_variant_id' => $variant->id, 'quantity' => 1])
        ->assertJsonPath('message', 'Товар добавлен в корзину');

    $this->postJson('/api/v1/cart/items', ['product_variant_id' => $variant->id, 'quantity' => 1], NO_LANGUAGE)
        ->assertJsonPath('message', "Tovar muvaffaqiyatli savatga qo'shildi");
});

it('caches the filter list separately per language', function () {
    $attribute = Attribute::factory()->create([
        'name' => ['uz' => 'Rang', 'ru' => 'Цвет', 'en' => 'Color'],
    ]);
    AttributeValue::factory()->create(['attribute_id' => $attribute->id]);

    // Filling the cache in Russian must not make English answer in Russian.
    $this->getJson('/api/v1/filter?lang=ru')->assertOk();
    $english = $this->getJson('/api/v1/filter?lang=en')->assertOk()->json();

    expect(json_encode($english, JSON_UNESCAPED_UNICODE))->toContain('Color')->not->toContain('Цвет');
    expect(Cache::has('filters.options.ru'))->toBeTrue();
    expect(Cache::has('filters.options.en'))->toBeTrue();
});

it('clears every language\'s cached filters when an attribute changes', function () {
    $attribute = Attribute::factory()->create(['name' => ['uz' => 'Rang', 'ru' => 'Цвет', 'en' => 'Color']]);
    $this->getJson('/api/v1/filter?lang=ru');
    $this->getJson('/api/v1/filter?lang=en');

    $attribute->update(['name' => 'Rangi']);

    expect(Cache::has('filters.options.ru'))->toBeFalse();
    expect(Cache::has('filters.options.en'))->toBeFalse();
});

it('serves the filter list, with attributes and values in the requested language', function () {
    $attribute = Attribute::factory()->create([
        'slug' => 'color',
        'name' => ['uz' => 'Rang', 'ru' => 'Цвет', 'en' => 'Color'],
        'unit' => null,
    ]);
    AttributeValue::factory()->create([
        'attribute_id' => $attribute->id,
        'value' => ['uz' => 'Qora', 'ru' => 'Чёрный', 'en' => 'Black'],
    ]);

    $this->getJson('/api/v1/filter?lang=ru')
        ->assertOk()
        ->assertJsonPath('0.name', 'Цвет')
        ->assertJsonPath('0.values.0.value', 'Чёрный');
});

it('returns translated names, not raw translation objects, from autocomplete', function () {
    Product::factory()->create([
        'slug' => 'chang-yutgich-test',
        'name' => ['uz' => 'Chang yutgich Test', 'ru' => 'Пылесос Test', 'en' => 'Test Vacuum'],
    ]);

    $this->getJson('/api/v1/search?q=Test&autocomplete=1&lang=en')
        ->assertOk()
        ->assertJsonPath('0.name', 'Test Vacuum');
});

it('translates validation errors', function () {
    $this->postJson('/api/v1/register?lang=ru', [])
        ->assertStatus(422)
        ->assertJsonPath('errors.phone.0', 'Поле телефон обязательно для заполнения.');

    $this->postJson('/api/v1/register', [], NO_LANGUAGE)
        ->assertJsonPath('errors.phone.0', 'Telefon raqami kiritilishi shart.');

    $this->postJson('/api/v1/register?lang=en', [])
        ->assertJsonPath('errors.phone.0', 'The phone field is required.');
});

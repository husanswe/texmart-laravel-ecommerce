<?php

use App\Models\Brand;
use App\Models\Product;
use App\Models\ProductImage;

it('finds products by brand name and returns what a product card needs', function () {
    $apple = Brand::factory()->create(['name' => 'Apple', 'slug' => 'apple']);
    $xiaomi = Brand::factory()->create(['name' => 'Xiaomi', 'slug' => 'xiaomi']);

    Product::factory()->create(['brand_id' => $apple->id, 'name' => 'iPhone 16', 'slug' => 'iphone-16']);
    $redmi = Product::factory()->create(['brand_id' => $xiaomi->id, 'name' => 'Redmi Note 14', 'slug' => 'redmi-note-14']);
    ProductImage::factory()->create(['product_id' => $redmi->id, 'image_path' => 'product-images/redmi.png']);

    $this->getJson('/api/v1/search?q=xiaomi')
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.slug', 'redmi-note-14')
        ->assertJsonPath('data.0.brand.name', 'Xiaomi')
        ->assertJsonPath('data.0.images.0.url', asset('storage/product-images/redmi.png'))
        ->assertJsonPath('meta.total', 1);
});

it('returns no suggestions for a one-character autocomplete term', function () {
    Product::factory()->create(['name' => 'Xiaomi Redmi']);

    $this->getJson('/api/v1/search?q=x&autocomplete=1')
        ->assertOk()
        ->assertExactJson([]);
});

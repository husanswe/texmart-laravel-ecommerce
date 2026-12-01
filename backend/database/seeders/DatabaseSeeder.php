<?php

namespace Database\Seeders;

use App\Models\User;
use Database\Seeders\BrandSeeder;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Seeders write plain strings into translatable columns; with the locale
        // pinned to uz those strings become the Uzbek translation.
        app()->setLocale('uz');

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
        
        $this->call([
            UserSeeder::class,
            CategorySeeder::class,
            BrandSeeder::class,
            AttributeSeeder::class,
            AttributeCategorySeeder::class,
            ProductSeeder::class,
            ProductImageSeeder::class,
            OrderSeeder::class,
            // Russian and English content, applied on top of the Uzbek above.
            TranslationSeeder::class,
        ]);
    }
}

<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $electronics = \App\Models\Category::create(['name' => 'Electronics']);
        $laptops = \App\Models\Category::create(['name' => 'Laptops', 'parent_id' => $electronics->id]);
        $phones = \App\Models\Category::create(['name' => 'Phones', 'parent_id' => $electronics->id]);

        // 2. Create 5000 Products (Faceted Data)
        $brands = ['Apple', 'Samsung', 'Dell', 'Sony', 'HP'];
        $cats = [$laptops->id, $phones->id];

        for ($i = 0; $i < 5000; $i++) {
            \App\Models\Product::create([
                'name' => $brands[array_rand($brands)] . " Pro " . $i,
                'brand' => $brands[array_rand($brands)],
                'category_id' => $cats[array_rand($cats)],
                'price' => rand(500, 2000),
                'specs' => json_encode(['color' => 'Silver', 'os' => 'Standard Edition']),
            ]);
        }

        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
    }
}

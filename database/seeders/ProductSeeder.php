<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use Faker\Factory as Faker;

class ProductSeeder extends Seeder
{
    public function run()
    {
        $faker = Faker::create();

        // Create 10000 products for testing slow queries
        for ($i = 0; $i < 10000; $i++) {
            Product::create([
                'name' => $faker->words(3, true),
                'description' => $faker->paragraph(),
                'price' => $faker->randomFloat(2, 10, 1000),
                'category' => $faker->randomElement(['Electronics', 'Clothing', 'Food', 'Books', 'Sports']),
                'stock' => $faker->numberBetween(0, 500)
            ]);
        }
    }
}

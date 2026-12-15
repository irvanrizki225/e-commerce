<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->unique()->words(4, true);
        $price = fake()->numberBetween(50, 5000) * 1000;

        return [
            'category_id' => Category::factory(),
            'name' => Str::title($name),
            'slug' => Str::slug($name),
            'sku' => 'BK-'.fake()->unique()->numerify('####'),
            'description' => fake()->sentence(),
            'price' => $price,
            'old_price' => (int) ($price * 1.4),
            'stock' => fake()->numberBetween(5, 200),
            'rating' => fake()->randomFloat(1, 4, 5),
            'sold' => fake()->numberBetween(10, 5000),
            'image' => 'images/products/semen-portland-komposit-40-kg.jpg',
            'specs' => ['Garansi' => 'Garansi resmi 1 tahun'],
            'is_active' => true,
        ];
    }
}

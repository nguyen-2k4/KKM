<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        return [
            'name' => fake()->words(3, true),
            'brand' => fake()->randomElement(['Wecure', 'Pink Rosa', 'Rubato', '17Hours']),
            'category' => fake()->randomElement(['skin-care', 'body-care', 'hair-care', 'perfume']),
            'image' => 'kkm_prod_1.jpg',
            'price' => fake()->randomFloat(2, 100000, 1500000),
            'old_price' => fake()->randomFloat(2, 1500000, 2000000),
            'rating' => 4.5,
            'review_count' => fake()->numberBetween(1, 100),
            'keywords' => 'cosmetics, skincare, beauty',
            'description' => fake()->paragraph(),
            'ingredients' => 'Natural Extracts, Water, Glycerin',
            'usage_info' => 'Apply gently on clean skin.',
            'is_new' => fake()->boolean(),
            'is_hot' => fake()->boolean(),
        ];
    }
}

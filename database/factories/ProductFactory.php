<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'Description' => fake()->text(200),
            'price' => fake()->randomFloat(2, 50, 5000),
            'Quantity' => fake()->numberBetween(5, 500),
            'featured_photo' => 'backend/featured_photo/nophoto.jpg',
            'category_id' => fake()->numberBetween(1, 30),
        ];
    }
}

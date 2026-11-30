<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\User;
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
        $category = ProductCategory::query()->firstOrCreate([
            'nama' => fake()->randomElement(['Furniture', 'Elektronik', 'Textil', 'Peralatan']),
        ]);

        return [
            'name' => fake()->words(3, true),
            'category_id' => $category->id,
            'stock' => fake()->numberBetween(5, 100),
            'price' => fake()->numberBetween(100000, 5000000),
            'status' => fake()->randomElement(['aktif', 'promo']),
            'created_by' => User::query()->inRandomOrder()->value('id') ?? User::factory()->create()->id,
        ];
    }
}

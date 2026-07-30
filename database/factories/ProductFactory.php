<?php

namespace Database\Factories;

use App\Models\Category;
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
            'name' => fake()->randomElement([
                'Roti Tawar', 'Roti Coklat', 'Roti Keju', 'Roti Pisang Coklat',
                'Kue Bolu', 'Donat Gula', 'Croissant', 'Roti Sobek',
            ]).' '.fake()->word(),
            'description' => fake()->sentence(),
            'category_id' => fn () => Category::query()->inRandomOrder()->value('id')
                ?? Category::factory()->create()->id,
            'price' => fake()->numberBetween(5, 100) * 1000,
            'stock' => fake()->numberBetween(0, 100),
            'image' => null,
            'is_active' => true,
        ];
    }
}

<?php

namespace Database\Factories;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'total_price' => fake()->numberBetween(10, 500) * 1000,
            'status' => fake()->randomElement(OrderStatus::cases()),
            'latitude' => fake()->latitude(-8.9, -5.9),
            'longitude' => fake()->longitude(105.0, 114.5),
            'delivery_address' => fake()->address(),
        ];
    }
}

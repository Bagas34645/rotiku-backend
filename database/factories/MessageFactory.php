<?php

namespace Database\Factories;

use App\Models\Message;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Message>
 */
class MessageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $customer = User::factory();

        return [
            'customer_id' => $customer,
            'sender_id' => $customer,
            'is_from_admin' => false,
            'body' => fake()->sentence(),
            'read_at' => null,
        ];
    }

    public function fromAdmin(): static
    {
        return $this->state(fn (array $attributes) => [
            'sender_id' => User::factory()->admin(),
            'is_from_admin' => true,
        ]);
    }
}

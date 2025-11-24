<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Subscription>
 */
class SubscriptionFactory extends Factory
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
            'plan' => fake()->randomElement(['Basic', 'Pro', 'Enterprise']),
            'status' => fake()->randomElement(['active', 'canceled', 'expired']),
            'expires_at' => fake()->dateTimeBetween('now', '+1 year'),
        ];
    }
}   

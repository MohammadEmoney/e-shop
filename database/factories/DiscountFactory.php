<?php

namespace Database\Factories;

use App\Models\Discount;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Discount>
 */
class DiscountFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'code' => fake()->unique()->bothify('?????-#####'),
            'type' => Discount::TYPE_PERCENTAGE,
            'value' => fake()->numberBetween(5, 50),
            'expires_at' => null,
            'min_cart_price' => null,
            'max_cart_price' => null,
            'usage_limit' => null,
            'used_count' => 0,
            'is_active' => true,
            'user_id' => null,
        ];
    }

    /**
     * Indicate that the discount is a fixed amount (in toman).
     */
    public function fixed(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => Discount::TYPE_FIXED,
            'value' => fake()->numberBetween(10000, 200000),
        ]);
    }

    /**
     * Indicate that the discount has expired.
     */
    public function expired(): static
    {
        return $this->state(fn (array $attributes) => [
            'expires_at' => now()->subDay(),
        ]);
    }
}

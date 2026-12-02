<?php

namespace Database\Factories;

use App\Models\Feedback;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Feedback>
 */
class FeedbackFactory extends Factory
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
            'email' => fake()->safeEmail(),
            'category' => fake()->randomElement(array_keys(Feedback::CATEGORIES)),
            'rating' => fake()->numberBetween(3, 5),
            'message' => fake()->paragraph(),
            'status' => Feedback::STATUS_UNREAD,
            'admin_note' => null,
            'ip_address' => fake()->ipv4(),
            'user_agent' => fake()->userAgent(),
            'reviewed_at' => null,
        ];
    }
}

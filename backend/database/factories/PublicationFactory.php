<?php

namespace Database\Factories;

use App\Models\Publication;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Publication>
 */
class PublicationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => 1,
            'title' => fake()->sentence(4),
            'content' => fake()->paragraph(),
            'social_network' => fake()->randomElement(['instagram', 'facebook', 'linkedin', 'tiktok']),
            'status' => fake()->randomElement(['draft', 'scheduled', 'published', 'canceled']),


            'scheduled_at' => fake()->optional()->dateTimeBetween('+1 days', '+1 week'),
            'published_at' => fake()->optional()->dateTimeBetween('-1 month', 'now'),
        ];
    }
}

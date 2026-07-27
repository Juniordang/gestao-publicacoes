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
        $status = fake()->randomElement(['draft', 'scheduled', 'published', 'canceled']);

        $scheduleAt = null;
        $publishedAt = null;

        if ($status === 'scheduled') {
            $scheduleAt = fake()->dateTimeBetween('+1 day', '+1 month')->format('Y-m-d H:i:s');
        } elseif ($status === 'published') {
            $publishedAt = fake()->dateTimeBetween('-1 month', 'now')->format('Y-m-d H:i:s');
        }

        return [
            'user_id' => 1,
            'title' => fake()->sentence(4),
            'content' => fake()->paragraph(),
            'social_network' => fake()->randomElement(['instagram', 'facebook', 'linkedin', 'tiktok', 'other']),
            'status' => $status,


            'scheduled_at' => $scheduleAt,
            'published_at' => $publishedAt,
        ];
    }
}

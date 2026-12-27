<?php

namespace Database\Factories;

use App\Models\Announcement;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Announcement>
 */
class AnnouncementFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(6),
            'slug' => fake()->unique()->slug(),
            'body' => fake()->paragraphs(3, true),
            'audience' => fake()->randomElement(['all', 'applicants', 'accepted_only']),
            'is_published' => false,
            'published_at' => null,
            'created_by' => User::factory(),
        ];
    }
}

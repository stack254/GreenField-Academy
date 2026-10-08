<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class AnnouncementFactory extends Factory
{
    public function definition(): array
    {
        return ['title' => fake()->sentence(), 'body' => fake()->paragraph(), 'published_at' => null];
    }

    public function published(): static
    {
        return $this->state(fn (array $attributes): array => ['published_at' => now()->subDay()]);
    }
}

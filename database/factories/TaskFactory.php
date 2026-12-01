<?php

namespace Database\Factories;

use App\Models\Family;
use App\Models\Task;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Task>
 */
class TaskFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'family_id' => Family::factory(),
            'title' => fake()->randomElement(['Empty the dishwasher', 'Take out the trash', 'Feed the cat', 'Tidy your room']),
        ];
    }

    public function done(): static
    {
        return $this->state(['completed_at' => now()]);
    }
}

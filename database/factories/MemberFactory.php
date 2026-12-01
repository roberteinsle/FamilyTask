<?php

namespace Database\Factories;

use App\Models\Family;
use App\Models\Member;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Member>
 */
class MemberFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'family_id' => Family::factory(),
            'name' => fake()->firstName(),
            'role' => Member::ROLE_PARENT,
        ];
    }

    public function child(): static
    {
        return $this->state(['role' => Member::ROLE_CHILD]);
    }

    public function withUser(?User $user = null): static
    {
        return $this->state(fn () => ['user_id' => $user?->id ?? User::factory()]);
    }
}

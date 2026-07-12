<?php

namespace Database\Factories;

use App\Models\VillageGoal;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<VillageGoal>
 */
class VillageGoalFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence(5),
            'description' => $this->faker->paragraph(2),
            'sort_order' => $this->faker->numberBetween(1, 10),
            'is_published' => true,
            'published_at' => now(),
        ];
    }

    public function unpublished(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_published' => false,
            'published_at' => null,
        ]);
    }
}

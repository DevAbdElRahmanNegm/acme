<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Skill>
 */
class SkillFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->word(),
            'category' => fake()->randomElement(['Technical', 'Soft Skills', 'Management', 'Design', 'Other']),
            'proficiency_level' => fake()->optional()->numberBetween(1, 5),
            'is_active' => true,
            'description' => fake()->optional()->paragraph(),
            'attachments' => null,
            'tags' => null,
            'notes' => fake()->optional()->text(),
        ];
    }
}

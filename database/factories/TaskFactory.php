<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Task>
 */
class TaskFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->sentence(4),
            'project_id' => \App\Models\Project::factory(),
            'company_id' => function (array $attributes) {
                return \App\Models\Project::find($attributes['project_id'])->company_id;
            },
        ];
    }
}

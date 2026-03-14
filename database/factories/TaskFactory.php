<?php

namespace Database\Factories;

use App\Models\TaskList;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class TaskFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(3),
            'description' => fake()->paragraph(),
            'list_id' => TaskList::factory(),
            'user_id' => User::factory(),
            'status' => fake()->randomElement(['pending', 'in_progress', 'completed']),
            'order' => fake()->numberBetween(0, 20),
        ];
    }
}
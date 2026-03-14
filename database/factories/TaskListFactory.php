<?php

namespace Database\Factories;

use App\Models\Board;
use Illuminate\Database\Eloquent\Factories\Factory;

class TaskListFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->randomElement(['To Do', 'In Progress', 'Done', 'Review']),
            'board_id' => Board::factory(),
            'order' => fake()->numberBetween(0, 10),
        ];
    }
}
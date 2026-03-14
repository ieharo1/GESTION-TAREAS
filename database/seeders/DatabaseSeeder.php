<?php

namespace Database\Seeders;

use App\Models\Board;
use App\Models\Project;
use App\Models\Task;
use App\Models\TaskList;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@trello.com',
            'password' => bcrypt('password'),
        ]);

        $projects = Project::factory(3)->create(['user_id' => $admin->id]);

        foreach ($projects as $project) {
            $board = Board::factory()->create(['project_id' => $project->id]);

            $lists = TaskList::factory(3)->create(['board_id' => $board->id]);

            foreach ($lists as $list) {
                Task::factory(5)->create(['list_id' => $list->id]);
            }
        }
    }
}
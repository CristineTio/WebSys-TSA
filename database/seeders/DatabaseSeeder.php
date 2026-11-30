<?php

namespace Database\Seeders;

use App\Models\Task;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create exactly one user record
        User::create([
            'username'  => 'jdelacruz',
            'full_name' => 'Juan Dela Cruz',
            'email'     => 'juan.delacruz@example.com',
        ]);

        // Dates: Yesterday, Today, Tomorrow
        $yesterday = Carbon::yesterday()->toDateString();
        $today     = Carbon::today()->toDateString();
        $tomorrow  = Carbon::tomorrow()->toDateString();

        // 2. Populate at least 8 tasks spanning 3 different dates
        $tasks = [
            // Yesterday (2 tasks)
            ['title' => 'Set up Laravel project environment', 'status' => 'completed', 'task_date' => $yesterday],
            ['title' => 'Review TSA1 database schema', 'status' => 'completed', 'task_date' => $yesterday],

            // Today (4 tasks)
            ['title' => 'Build database migrations and models', 'status' => 'completed', 'task_date' => $today],
            ['title' => 'Create DatabaseSeeder for tasks and user', 'status' => 'pending', 'task_date' => $today],
            ['title' => 'Configure web routes and controller logic', 'status' => 'pending', 'task_date' => $today],
            ['title' => 'Style Blade views with navigation bar', 'status' => 'pending', 'task_date' => $today],

            // Tomorrow (2 tasks)
            ['title' => 'Test all 4 pages in browser', 'status' => 'pending', 'task_date' => $tomorrow],
            ['title' => 'Submit final Laravel project repository', 'status' => 'pending', 'task_date' => $tomorrow],
        ];

        foreach ($tasks as $task) {
            Task::create($task);
        }
    }
}
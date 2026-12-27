<?php

namespace Database\Seeders;

use App\Models\Task;
use Illuminate\Database\Seeder;

class TaskSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tasks = [
            [
                'title' => 'Set up MariaDB database schema',
                'description' => 'Run migrations and verify the tasks table structure.',
                'status' => 'done',
                'priority' => 'high',
            ],
            [
                'title' => 'Review REST API endpoints',
                'description' => 'Verify CRUD endpoints and /api/health response format.',
                'status' => 'in_progress',
                'priority' => 'high',
            ],
            [
                'title' => 'Connect React frontend to API',
                'description' => 'Configure VITE_API_URL and confirm CORS headers.',
                'status' => 'todo',
                'priority' => 'medium',
            ],
            [
                'title' => 'Add automated pipeline checks',
                'description' => 'Run linting, unit tests, and production builds in CI.',
                'status' => 'todo',
                'priority' => 'low',
            ],
        ];

        foreach ($tasks as $task) {
            Task::firstOrCreate(['title' => $task['title']], $task);
        }
    }
}

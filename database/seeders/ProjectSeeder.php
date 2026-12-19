<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    /**
     * Seed some demo projects with tasks.
     */
    public function run(): void
    {
        $priority = 1;

        foreach (['Website Redesign', 'Mobile App', 'Marketing'] as $projectName) {
            $project = Project::create(['name' => $projectName]);

            foreach (range(1, 3) as $taskNumber) {
                Task::create([
                    'name' => "{$projectName} task {$taskNumber}",
                    'priority' => $priority++,
                    'project_id' => $project->id,
                ]);
            }
        }
    }
}

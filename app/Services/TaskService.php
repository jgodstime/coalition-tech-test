<?php

namespace App\Services;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class TaskService
{
    /**
     * Get tasks ordered by priority, optionally for a single project.
     *
     * @return Collection<int, Task>
     */
    public function list(?Project $project = null): Collection
    {
        return Task::query()
            ->with('project')
            ->when($project, fn ($query) => $query->whereBelongsTo($project))
            ->orderBy('priority')
            ->orderBy('id')
            ->get();
    }

    /**
     * Create a task at the bottom of the priority list.
     *
     * @param  array{name: string, project_id?: int|null}  $attributes
     */
    public function create(array $attributes): Task
    {
        return Task::create([
            ...$attributes,
            'priority' => (Task::max('priority') ?? 0) + 1,
        ]);
    }

    /**
     * Update a task's details.
     *
     * @param  array{name: string, project_id?: int|null}  $attributes
     */
    public function update(Task $task, array $attributes): Task
    {
        $task->update($attributes);

        return $task;
    }

    /**
     * Delete a task and close the gap it leaves in the priority list.
     */
    public function delete(Task $task): void
    {
        DB::transaction(function () use ($task): void {
            $task->delete();

            Task::query()
                ->where('priority', '>', $task->priority)
                ->decrement('priority');
        });
    }

    /**
     * Reorder tasks using their existing priorities, so other projects aren't affected.
     *
     * @param  array<int, int>  $orderedTaskIds
     */
    public function reorder(array $orderedTaskIds): void
    {
        DB::transaction(function () use ($orderedTaskIds): void {
            $priorities = Task::whereKey($orderedTaskIds)
                ->orderBy('priority')
                ->lockForUpdate()
                ->pluck('priority');

            foreach ($orderedTaskIds as $index => $taskId) {
                Task::whereKey($taskId)->update(['priority' => $priorities[$index]]);
            }
        });
    }
}

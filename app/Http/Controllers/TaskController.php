<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Project;
use App\Models\Task;
use App\Services\TaskService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TaskController extends Controller
{
    public function __construct(private TaskService $taskService) {}

    /**
     * Show the task list, optionally filtered by the selected project.
     */
    public function index(Request $request): View
    {
        $selectedProject = Project::find($request->integer('project'));

        return view('tasks.index', [
            'tasks' => $this->taskService->list($selectedProject),
            'projects' => Project::orderBy('name')->get(),
            'selectedProject' => $selectedProject,
        ]);
    }

    /**
     * Store a newly created task.
     */
    public function store(StoreTaskRequest $request): RedirectResponse
    {
        $task = $this->taskService->create($request->validated());

        return to_route('tasks.index', ['project' => $task->project_id])
            ->with('status', 'Task added.');
    }

    /**
     * Show the form for editing a task.
     */
    public function edit(Task $task): View
    {
        return view('tasks.edit', [
            'task' => $task,
            'projects' => Project::orderBy('name')->get(),
        ]);
    }

    /**
     * Update the given task.
     */
    public function update(UpdateTaskRequest $request, Task $task): RedirectResponse
    {
        $this->taskService->update($task, $request->validated());

        return to_route('tasks.index', ['project' => $task->project_id])
            ->with('status', 'Changes saved.');
    }

    /**
     * Delete the given task.
     */
    public function destroy(Task $task): RedirectResponse
    {
        $this->taskService->delete($task);

        return back()->with('status', 'Task deleted.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReorderTasksRequest;
use App\Services\TaskService;
use Illuminate\Http\Response;

class TaskOrderController extends Controller
{
    /**
     * Save the new task order after a drag and drop in the browser.
     */
    public function update(ReorderTasksRequest $request, TaskService $taskService): Response
    {
        $taskService->reorder($request->validated('tasks'));

        return response()->noContent();
    }
}

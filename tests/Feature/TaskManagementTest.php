<?php

use App\Models\Project;
use App\Models\Task;

test('the task list shows tasks ordered by priority', function () {
    Task::factory()->create(['name' => 'Second', 'priority' => 2]);
    Task::factory()->create(['name' => 'First', 'priority' => 1]);

    $this->get(route('tasks.index'))
        ->assertOk()
        ->assertSeeInOrder(['First', 'Second']);
});

test('the task list can be filtered by project', function () {
    $project = Project::factory()->create();
    Task::factory()->for($project)->create(['name' => 'Inside project']);
    Task::factory()->create(['name' => 'Outside project']);

    $this->get(route('tasks.index', ['project' => $project->id]))
        ->assertOk()
        ->assertSee('Inside project')
        ->assertDontSee('Outside project');
});

test('a new task is added at the bottom of the priority list', function () {
    $project = Project::factory()->create();
    Task::factory()->create(['priority' => 1]);

    $this->post(route('tasks.store'), ['name' => 'Write docs', 'project_id' => $project->id])
        ->assertRedirect(route('tasks.index', ['project' => $project->id]));

    $this->assertDatabaseHas('tasks', [
        'name' => 'Write docs',
        'priority' => 2,
        'project_id' => $project->id,
    ]);
});

test('a task requires a name', function () {
    $this->post(route('tasks.store'), ['name' => ''])
        ->assertSessionHasErrors('name');

    expect(Task::count())->toBe(0);
});

test('a task can be updated', function () {
    $task = Task::factory()->create(['name' => 'Old name']);
    $project = Project::factory()->create();

    $this->put(route('tasks.update', $task), ['name' => 'New name', 'project_id' => $project->id])
        ->assertRedirect();

    expect($task->fresh())
        ->name->toBe('New name')
        ->project_id->toBe($project->id);
});

test('deleting a task closes the gap in priorities', function () {
    $first = Task::factory()->create(['priority' => 1]);
    $second = Task::factory()->create(['priority' => 2]);
    $third = Task::factory()->create(['priority' => 3]);

    $this->delete(route('tasks.destroy', $second))->assertRedirect();

    $this->assertModelMissing($second);
    expect($first->fresh()->priority)->toBe(1)
        ->and($third->fresh()->priority)->toBe(2);
});

test('tasks can be reordered', function () {
    $first = Task::factory()->create(['priority' => 1]);
    $second = Task::factory()->create(['priority' => 2]);
    $third = Task::factory()->create(['priority' => 3]);

    $this->patchJson(route('tasks.order.update'), ['tasks' => [$third->id, $first->id, $second->id]])
        ->assertNoContent();

    expect($third->fresh()->priority)->toBe(1)
        ->and($first->fresh()->priority)->toBe(2)
        ->and($second->fresh()->priority)->toBe(3);
});

test('reordering a project keeps other tasks in place', function () {
    $project = Project::factory()->create();
    $projectTaskA = Task::factory()->for($project)->create(['priority' => 1]);
    $otherTask = Task::factory()->create(['priority' => 2]);
    $projectTaskB = Task::factory()->for($project)->create(['priority' => 3]);

    $this->patchJson(route('tasks.order.update'), ['tasks' => [$projectTaskB->id, $projectTaskA->id]])
        ->assertNoContent();

    expect($projectTaskB->fresh()->priority)->toBe(1)
        ->and($otherTask->fresh()->priority)->toBe(2)
        ->and($projectTaskA->fresh()->priority)->toBe(3);
});

test('reordering rejects unknown tasks', function () {
    $this->patchJson(route('tasks.order.update'), ['tasks' => [999]])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('tasks.0');
});

test('a project can be created', function () {
    $this->post(route('projects.store'), ['name' => 'Website'])
        ->assertRedirect();

    $this->assertDatabaseHas('projects', ['name' => 'Website']);
});

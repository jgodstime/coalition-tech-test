@extends('layouts.app')

@section('title', 'Edit task')

@section('content')
    <h1>Edit task</h1>

    <form method="POST" action="{{ route('tasks.update', $task) }}" class="stacked-form card">
        @csrf
        @method('PUT')

        <label for="name">Task name</label>
        <input id="name" type="text" name="name" value="{{ old('name', $task->name) }}" required maxlength="255">

        <label>Project</label>
        @include('tasks._project-select', ['selectedProjectId' => $task->project_id])

        <div class="form-actions">
            <button type="submit">Save</button>
            <a href="{{ route('tasks.index', ['project' => $task->project_id]) }}">Cancel</a>
        </div>
    </form>
@endsection

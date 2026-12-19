@extends('layouts.app')

@section('content')
    <h1>Tasks</h1>

    <section class="toolbar">
        {{-- filter project form --}}
        <form method="GET" action="{{ route('tasks.index') }}">
            <label for="project-filter">Project</label>
            <select id="project-filter" name="project" onchange="this.form.submit()">
                <option value="">All tasks</option>
                @foreach ($projects as $project)
                    <option value="{{ $project->id }}" @selected($selectedProject?->is($project))>
                        {{ $project->name }}
                    </option>
                @endforeach
            </select>
        </form>

        {{-- store project form  --}}
        <form method="POST" action="{{ route('projects.store') }}" class="inline-form">
            @csrf
            <input type="text" name="name" placeholder="New project name" required maxlength="255">
            <button type="submit">Add project</button>
        </form>
    </section>

    {{-- store task form --}}
    <form method="POST" action="{{ route('tasks.store') }}" class="inline-form card">
        @csrf
        <input type="text" name="name" value="{{ old('name') }}" placeholder="What needs to be done?" required maxlength="255" autofocus>
        @include('tasks._project-select', ['selectedProjectId' => $selectedProject?->id])
        <button type="submit">Add task</button>
    </form>

    @if ($tasks->isEmpty())
        <p class="empty">No tasks yet. Add one above.</p>
    @else
        <p class="hint">Drag tasks to change their priority. #1 is the most important.</p>

        <ol id="task-list" class="task-list" data-reorder-url="{{ route('tasks.order.update') }}">
            @foreach ($tasks as $task)
                <li class="task" draggable="true" data-task-id="{{ $task->id }}">
                    <span class="handle">☰</span>
                    <span class="priority">#{{ $task->priority }}</span>
                    <span class="name">{{ $task->name }}</span>
                    @if ($task->project)
                        <span class="badge">{{ $task->project->name }}</span>
                    @endif

                    <span class="actions">
                        <a href="{{ route('tasks.edit', $task) }}">Edit</a>
                        {{-- delet task form --}}
                        <form method="POST" action="{{ route('tasks.destroy', $task) }}" onsubmit="return confirm('Delete this task?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="link-danger">Delete</button>
                        </form>
                    </span>
                </li>
            @endforeach
        </ol>
    @endif
@endsection

@push('scripts')
    <script src="{{ asset('js/task-reorder.js') }}"></script>
@endpush

<select name="project_id" aria-label="Project">
    <option value="">No project</option>
    @foreach ($projects as $project)
        <option value="{{ $project->id }}" @selected((int) old('project_id', $selectedProjectId) === $project->id)>
            {{ $project->name }}
        </option>
    @endforeach
</select>

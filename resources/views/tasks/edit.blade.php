<link rel="stylesheet" href="{{ asset('css/style.css') }}">
<div class="div-edit">
    <h1>Edit task</h1>

    <form method="POST" action="{{ route('tasks.update', $task->id) }}" method="POST">
        @csrf
        <input type="text" name="name" value="{{ $task->name }}" required>
        <select name="project_id">
            <option value="">No projects</option>
            @foreach($projects as $project)
                <option value="{{ $project->id }}">{{ $project->name }}</option>
            @endforeach
        </select>
        <button class="button green" type="submit">Save</button>
    </form>
</div>

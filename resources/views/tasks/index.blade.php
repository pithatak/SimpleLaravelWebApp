<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<link rel="stylesheet" href="{{ asset('css/style.css') }}">

<div class="parent">
    <div class="div1">
        <h1>All tasks</h1>
        <ul id="task-list">
            <li class="task-header">
                <span>#</span>
                <span>Task Name</span>
                <span>Project</span>
                <span>Actions</span>
            </li>

            @if (!empty($tasks))
                @foreach($tasks as $index => $task)
                    <li class="task-item" data-id="{{ $task->id }}">
                        <span>{{ $index + 1 }}</span>
                        <span><strong>{{ $task->name }}</strong></span>
                        <span>
                            @if (!empty($task->project))
                                {{ $task->project->name }}
                            @else
                                -
                            @endif
                        </span>
                        <div class="buttons">
                            <a href="{{ route('tasks.edit', $task->id) }}">
                                <button class="button blue">Edit</button>
                            </a>
                            <form action="{{ route('tasks.delete', $task->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button class="button red" type="submit">Delete</button>
                            </form>
                        </div>
                    </li>
                @endforeach
            @else
                <li>No issues</li>
            @endif
        </ul>
    </div>
    <div class="div2">
        <h1>All projects</h1>
        <form method="GET" action="{{ url('/') }}">
            <select name="project_id" onchange="this.form.submit()">
                @if (!empty($projects))
                    <option value="">All projects</option>
                    @foreach($projects as $index => $project)
                        <option value="{{ $project->id }}" @if ($projectId == $project->id) selected @endif>
                            {{ $project->name }}
                        </option>
                    @endforeach
                @else
                    <option disabled>No projects found</option>
                @endif
            </select>
        </form>
    </div>
    <div class="div3">
        <h1>Add new task</h1>
        <form method="POST" action="{{ route('tasks.store') }}">
            @csrf
            <input type="text" name="name" placeholder="Task name" required>
            <select name="project_id">
                <option value="">No projects</option>
                @foreach($projects as $project)
                    <option value="{{ $project->id }}">{{ $project->name }}</option>
                @endforeach
            </select>
            <button class="button green" type="submit">Add</button>
        </form>
    </div>
    <div class="div4">
        <h1>Add new project</h1>
        <form method="POST" action="{{ route('projects.store') }}">
            @csrf
            <input type="text" name="name" placeholder="Project name">
            <button class="button green" type="submit">Add</button>
        </form>
    </div>
</div>

<script>
    new Sortable(document.getElementById('task-list'), {
        animation: 150,
        onEnd: function () {
            let order = [];
            document.querySelectorAll('#task-list li.task-item').forEach((el, index) => {
                order.push({id: el.dataset.id, priority: index + 1});
            });

            fetch("{{ route('tasks.reorder') }}", {
                method: "POST",
                headers: {
                    "X-CSRF-TOKEN": "{{ csrf_token() }}",
                    "Content-Type": "application/json",
                    "Accept": "application/json"
                },
                body: JSON.stringify({order: order})
            });
        }
    });
</script>

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;

use App\Models\Project;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $projects = Project::all();
        $query = Task::query();
        $projectId = '';

        if ($request->has('project_id') && $request->project_id != '') {
            $projectId = $request->project_id;
            $query->where('project_id', $projectId);
        }
        $tasks = $query->orderBy('priority')->get();

        return view('tasks/index', compact('tasks', 'projects', 'projectId'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'project_id' => ['nullable', 'exists:projects,id']
        ]);

        Task::create([
            'name' => $request->name,
            'priority' => 0,
            'project_id' => $request->project_id
        ]);

        return redirect('/?project_id=' . $request->project_id);
    }

    public function edit(Task $task)
    {
        $projects = Project::all();

        return view('tasks/edit', compact('task', 'projects'));
    }

    public function update(Request $request, Task $task)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'project_id' => ['nullable', 'exists:projects,id']
        ]);

        $task->name = $request->name;
        $task->project_id = $request->project_id;
        $task->save();

        return redirect('/');
    }

    public function delete(Task $task)
    {
        $task->delete();

        return redirect('/');
    }

    public function reorder(Request $request)
    {
        foreach ($request->order as $taskData) {
            Task::where('id', $taskData['id'])
                ->update(['priority' => $taskData['priority']]);
        }

        return response()->json(['status' => 'ok']);
    }
}

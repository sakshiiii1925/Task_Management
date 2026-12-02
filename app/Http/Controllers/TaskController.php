<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;

class TaskController extends Controller
{
    // Display all tasks
    public function index()
{
    $tasks = Task::with('attachments.user')->get();

    return view('tasks.index', compact('tasks'));
}

    // Display the task form
    public function create()
    {
        return view('tasks.create');
    }

    // Save a new task
   

public function store(Request $request)
{
    // Validate task details and attachment
    $validated = $request->validate([
        'title' => 'required|max:255',
        'description' => 'nullable',
        'status' => 'required|in:Pending,In Progress,Completed',
        'due_date' => 'nullable|date',
        'attachment' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png,txt|max:5120',
    ]);

    // Create task
    dd([
    'has_file' => $request->hasFile('attachment'),
    'file' => $request->file('attachment'),
    'all_inputs' => $request->all(),
]);
    $task = Task::create([
        'title' => $validated['title'],
        'description' => $validated['description'] ?? null,
        'status' => $validated['status'],
        'due_date' => $validated['due_date'] ?? null,
    ]);

    // Save attachment if a file was selected
    if ($request->hasFile('attachment')) {

        $file = $request->file('attachment');

        $path = $file->store('attachments', 'public');

        \App\Models\Attachment::create([
            'task_id' => $task->id,
            'user_id' => auth()->id(),
            'file_name' => $file->getClientOriginalName(),
            'file_path' => $path,
            'file_type' => $file->getClientMimeType(),
            'file_size' => $file->getSize(),
        ]);
    }

    return redirect('/tasks')
        ->with('success', 'Task created successfully!');
}

    public function edit($id)
{
    $task = Task::findOrFail($id);

    return view('tasks.edit', compact('task'));
}
public function update(Request $request, $id)
{
    $validated = $request->validate([
        'title' => 'required|string|max:100',
        'description' => 'nullable|string|max:1000',
        'status' => 'required|in:Pending,In Progress,Completed',
        'due_date' => 'nullable|date|after_or_equal:today',
    ]);

    $task = Task::findOrFail($id);

    $task->update($validated);

    return redirect('/tasks')
        ->with('success', 'Task updated successfully!');
}
public function destroy($id)
{
    $task = Task::findOrFail($id);

    $task->delete();

    return redirect('/tasks')->with('success', 'Task deleted successfully!');
}
}
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use App\Models\TaskComment;
use Illuminate\Support\Facades\Auth;

class TaskCommentController extends Controller
{
    // Store a new comment
    public function store(Request $request, $taskId)
    {
        $validated = $request->validate([
            'comment' => 'required|string|max:2000',
        ]);

        $task = Task::findOrFail($taskId);

        // Check whether the logged-in user can access this task
        if (Auth::user()->role === 'employee' &&
            $task->assigned_to != Auth::id()) {
            abort(403, 'You are not allowed to comment on this task.');
        }

        TaskComment::create([
            'task_id' => $task->id,
            'user_id' => Auth::id(),
            'comment' => $validated['comment'],
        ]);

        return back()->with('success', 'Comment added successfully!');
    }
    // Edit a comment
public function edit($id)
{
    $comment = Auth::user()
        ->taskComments()
        ->findOrFail($id);

    return view('comments.edit', compact('comment'));
}


// Update a comment
public function update(Request $request, $id)
{
    $validated = $request->validate([
        'comment' => 'required|string|max:2000',
    ]);

    $comment = Auth::user()
        ->taskComments()
        ->findOrFail($id);

    $comment->update([
        'comment' => $validated['comment'],
    ]);

    return redirect()->back()
        ->with('success', 'Comment updated successfully!');
}


// Delete a comment
public function destroy($id)
{
    $comment = Auth::user()
        ->taskComments()
        ->findOrFail($id);

    $comment->delete();

    return redirect()->back()
        ->with('success', 'Comment deleted successfully!');
}
}
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use App\Models\Attachment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;


class AttachmentController extends Controller
{
    // Upload attachment
    public function store(Request $request, $taskId)
    {
        $task = Task::findOrFail($taskId);

        $user = Auth::user();

        if ($user->role == 'employee' && $task->assigned_to != $user->id) {
            abort(403, 'You are not authorized to upload files for this task.');
        }

        if (!in_array($user->role, ['manager', 'employee'])) {
            abort(403);
        }

        $request->validate([
            'attachment' => 'required|file|mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png,txt|max:5120',
        ]);

        $file = $request->file('attachment');

        $path = $file->store('attachments', 'public');

        Attachment::create([
            'task_id' => $task->id,
            'user_id' => $user->id,
            'file_name' => $file->getClientOriginalName(),
            'file_path' => $path,
            'file_type' => $file->getClientMimeType(),
            'file_size' => $file->getSize(),
        ]);

        return back()->with('success', 'File uploaded successfully!');
    }

    // Download attachment
    public function download($id)
    {
        $attachment = Attachment::with(['task', 'user'])
            ->findOrFail($id);

        $user = Auth::user();

        // Employee can download manager files only
        // for tasks assigned to that employee
        if ($user->role == 'employee') {

            if (
                $attachment->task->assigned_to != $user->id ||
                $attachment->user->role != 'manager'
            ) {
                abort(403, 'You are not authorized to download this file.');
            }

        } elseif ($user->role != 'manager') {

            abort(403);

        }

        // Check whether file exists
        if (!Storage::disk('public')->exists($attachment->file_path)) {
            abort(404, 'File not found.');
        }

        return Storage::disk('public')->download(
            $attachment->file_path,
            $attachment->file_name
        );
    }
  public function destroy($id)
{
    $attachment = Attachment::with(['task', 'user'])->findOrFail($id);

    $currentUser = auth()->user();

    // Manager can delete attachments
    if ($currentUser->role === 'manager') {
        // Allowed
    }

    // Employee can delete manager-uploaded files
    elseif ($currentUser->role === 'employee') {

        // Check whether this task belongs to the employee
        if ($attachment->task->assigned_to != $currentUser->id) {
            abort(403, 'You cannot delete files from another employee task.');
        }

        // Employee can delete only manager-uploaded files
        if ($attachment->user->role !== 'manager') {
            abort(403, 'You can only delete files uploaded by the manager.');
        }

    } else {
        abort(403, 'Unauthorized action.');
    }

    // Delete physical file
    Storage::disk('public')->delete($attachment->file_path);

    // Delete database record
    $attachment->delete();

    return redirect()->back()->with(
        'success',
        'Attachment deleted successfully!'
    );
}
// Display all employee-submitted files for Manager
public function employeeFiles(Request $request)
{
    // Only manager can access this page
    if (Auth::user()->role !== 'manager') {
        abort(403, 'Unauthorized access.');
    }

    // Get employee-uploaded attachments
    $query = Attachment::with(['task', 'user'])
        ->whereHas('user', function ($q) {
            $q->where('role', 'employee');
        });

    // Search by employee name or task title
    if ($request->filled('search')) {

        $search = $request->search;

        $query->where(function ($q) use ($search) {

            $q->whereHas('user', function ($userQuery) use ($search) {
                $userQuery->where('name', 'like', "%{$search}%");
            })

            ->orWhereHas('task', function ($taskQuery) use ($search) {
                $taskQuery->where('title', 'like', "%{$search}%");
            });

        });
    }

    // Latest uploaded files first
    $attachments = $query->latest()->paginate(10);

    return view('manager.employee-files', compact('attachments'));
}
}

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
}

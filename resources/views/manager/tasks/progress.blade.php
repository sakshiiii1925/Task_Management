
@extends('layouts.app')

@section('content')

<div class="container mt-4">

    <h2>Task Progress</h2>

<!-- Task Summary Cards -->

<div class="row g-3 mt-2 mb-4">

    <!-- Total Tasks -->
    <div class="col-md-6 col-lg-3">
        <div class="task-card h-100">
            <div class="d-flex justify-content-between align-items-center">

                <div>
                    <p class="text-muted mb-1">Total Tasks</p>
                    <h2 class="fw-bold mb-0">
                        {{ $totalTasks }}
                    </h2>
                </div>

                <div class="dashboard-icon">
                    <i class="bi bi-clipboard-check"></i>
                </div>

            </div>
        </div>
    </div>

    <!-- Completed Tasks -->
    <div class="col-md-6 col-lg-3">
        <div class="task-card h-100">
            <div class="d-flex justify-content-between align-items-center">

                <div>
                    <p class="text-muted mb-1">Completed</p>
                    <h2 class="fw-bold text-primary mb-0">
                        {{ $completedTasks }}
                    </h2>
                </div>

                <div class="dashboard-icon">
                    <i class="bi bi-check-circle"></i>
                </div>

            </div>
        </div>
    </div>

    <!-- In Progress Tasks -->
    <div class="col-md-6 col-lg-3">
        <div class="task-card h-100">
            <div class="d-flex justify-content-between align-items-center">

                <div>
                    <p class="text-muted mb-1">In Progress</p>
                    <h2 class="fw-bold text-success mb-0">
                        {{ $inProgressTasks }}
                    </h2>
                </div>

                <div class="dashboard-icon">
                    <i class="bi bi-hourglass-split"></i>
                </div>

            </div>
        </div>
    </div>

    <!-- Overdue Tasks -->
    <div class="col-md-6 col-lg-3">
        <div class="task-card h-100">
            <div class="d-flex justify-content-between align-items-center">

                <div>
                    <p class="text-muted mb-1">Overdue Tasks</p>
                    <h2 class="fw-bold text-danger mb-0">
                        {{ $dueTasks }}
                    </h2>
                </div>

                <div class="dashboard-icon">
                    <i class="bi bi-exclamation-circle"></i>
                </div>

            </div>
        </div>
    </div>

</div>

{{-- Priority Filter --}}
<div class="task-card mb-3">

    <form action="{{ url('/manager/tasks/progress') }}"
          method="GET">

        <div class="row align-items-end">

            <div class="col-md-4">
                <label class="form-label">
                    Filter by Priority
                </label>

                <select name="priority" class="form-select">

                    <option value="">All Priorities</option>

                    <option value="High"
                        {{ ($selectedPriority ?? '') == 'High' ? 'selected' : '' }}>
                        High
                    </option>

                    <option value="Medium"
                        {{ ($selectedPriority ?? '') == 'Medium' ? 'selected' : '' }}>
                        Medium
                    </option>

                    <option value="Low"
                        {{ ($selectedPriority ?? '') == 'Low' ? 'selected' : '' }}>
                        Low
                    </option>

                </select>
            </div>

            <div class="col-md-4 mt-3 mt-md-0">

                <button type="submit" class="btn btn-orange">
                    <i class="bi bi-funnel me-1"></i>
                    Apply Filter
                </button>

                <a href="{{ url('/manager/tasks/progress') }}"
                   class="btn btn-outline-secondary">
                    Reset
                </a>

            </div>

        </div>

    </form>

</div>


    <div class="card p-3 mt-3">

        <div class="table-responsive">

            <table class="table table-bordered table-hover">

                <thead>
                    <tr>
                        <th>Task ID</th>
                        <th>Task Title</th>
                        <th>Priority</th>
                        <th>Assigned Employee</th>
                        <th>Status</th>
                        <th>Due Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($tasks as $task)

                        <tr>
                            <td>{{ $task->id }}</td>

                            <td>{{ $task->title }}</td>
<td>
    @if($task->priority == 'High')
        <span class="badge bg-danger">
            <i class="bi bi-exclamation-circle me-1"></i>
            High
        </span>

    @elseif($task->priority == 'Medium')
        <span class="badge bg-warning text-dark">
            <i class="bi bi-dash-circle me-1"></i>
            Medium
        </span>

    @else
        <span class="badge bg-success">
            <i class="bi bi-arrow-down-circle me-1"></i>
            Low
        </span>
    @endif
</td>
                            <td>
                                {{ $task->assignedEmployee?->name ?? 'Not Assigned' }}
                            </td>

                          <td>
    @if($task->status == 'Pending')
        <span class="badge bg-warning text-dark">
            Pending
        </span>

    @elseif($task->status == 'In Progress')
        <span class="badge bg-success">
            In Progress
        </span>

    @elseif($task->status == 'Completed')
        <span class="badge bg-primary">
            Completed
        </span>
    @endif
</td>

                            <td>{{ $task->due_date ?? 'Not specified' }}</td>
                            <td>
    <div class="d-flex gap-2">

        <!-- Edit Button -->
        <a href="{{ url('/manager/tasks/' . $task->id . '/edit') }}"
           class="btn btn-sm btn-outline-primary">
            <i class="bi bi-pencil-square"></i> Edit
        </a>

        <!-- Delete Button -->
        <form action="{{ url('/manager/tasks/' . $task->id) }}"
              method="POST"
              class="delete-task-form">

            @csrf
            @method('DELETE')

            <button type="button"
                    class="btn btn-sm btn-danger delete-task-btn">
                <i class="bi bi-trash"></i> Delete
            </button>

        </form>

    </div>
</td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="text-center">
                                No tasks found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>
       

{{-- Task Discussions --}}
<h4 class="mt-4 mb-3">
    <i class="bi bi-chat-dots me-2"></i>
    Task Discussions
</h4>

<div class="row g-3">

@foreach($tasks as $task)

    <div class="col-12 col-xl-6">

    <div class="task-card h-100 p-3 discussion-card">

        <h5>{{ $task->title }}</h5>

        <p class="text-muted mb-3">
            Task ID: {{ $task->id }}
        </p>

{{-- Employee Submitted Files --}}
<hr class="my-3">

<h6>
    <i class="bi bi-paperclip me-2"></i>
    Employee Submitted Files
</h6>

@php
    $employeeAttachments = $task->attachments->filter(function ($attachment) {
        return $attachment->user && $attachment->user->role == 'employee';
    });
@endphp

@forelse($employeeAttachments as $attachment)

    <div class="border rounded p-3 mb-2">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

            <div>
                <i class="bi bi-file-earmark-text text-primary me-2"></i>

                <strong>{{ $attachment->file_name }}</strong>

                <br>

                <small class="text-muted">
                    Uploaded by: {{ $attachment->user->name }}
                </small>

                <br>

                <small class="text-muted">
                    Uploaded on:
                    {{ $attachment->created_at->format('d M Y, h:i A') }}
                </small>
            </div>

            <a href="{{ route('attachments.download', $attachment->id) }}"
               class="btn btn-sm btn-outline-primary">

                <i class="bi bi-download me-1"></i>
                Download

            </a>

        </div>

    </div>

@empty

    <p class="text-muted">
        No files submitted by the employee yet.
    </p>

@endforelse

        {{-- Existing Comments --}}
        <h6>Comments</h6>

        @forelse($task->comments as $comment)

            <div class="border rounded p-3 mb-2">

                <div class="d-flex justify-content-between flex-wrap">

                    <strong>
                        <i class="bi bi-person-circle me-1"></i>
                        {{ $comment->user->name ?? 'Unknown User' }}
                    </strong>

                    <small class="text-muted">
                        {{ $comment->created_at->format('d M Y, h:i A') }}
                    </small>

                </div>

                <p class="mb-0 mt-2">
                    {{ $comment->comment }}
                </p>
{{-- Edit and Delete Comment Buttons --}}
@if($comment->user_id == Auth::id())

    <div class="d-flex gap-2 mt-2">

        <a href="{{ route('comments.edit', $comment->id) }}"
           class="btn btn-sm btn-outline-primary">

            <i class="bi bi-pencil-square"></i>
            Edit

        </a>

        <form action="{{ route('comments.destroy', $comment->id) }}"
              method="POST"
              onsubmit="return confirm('Are you sure you want to delete this comment?');">

            @csrf
            @method('DELETE')

            <button type="submit" class="btn btn-sm btn-danger">

                <i class="bi bi-trash"></i>
                Delete

            </button>

        </form>

    </div>

@endif
            </div>

        @empty

            <p class="text-muted">
                No comments yet.
            </p>

        @endforelse

        {{-- Manager Comment Form --}}
        <form action="{{ route('tasks.comments.store', $task->id) }}"
              method="POST"
              class="mt-3">

            @csrf

            <label class="form-label">
                <strong>Write a Comment</strong>
            </label>

            <textarea name="comment"
                      class="form-control mb-2"
                      rows="2"
                      maxlength="2000"
                      placeholder="Write your reply..."
                      required></textarea>

            <button type="submit" class="btn btn-orange">
                <i class="bi bi-send me-1"></i>
                Post Comment
            </button>

        </form>

    </div>
</div>
@endforeach
</div>

@endsection

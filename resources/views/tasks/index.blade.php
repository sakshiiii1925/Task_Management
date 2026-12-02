
@extends('layouts.app')

@section('title', 'All Tasks')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="page-title">All Tasks</h2>
        <p class="text-muted">Manage and track all your tasks.</p>
    </div>

    
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@forelse($tasks as $task)

    <div class="task-card">

        <div class="d-flex justify-content-between align-items-start">

            <div>
                <h5 class="fw-bold">{{ $task->title }}</h5>

                <p class="text-muted mb-2">
                    {{ $task->description ?? 'No description available' }}
                </p>
            </div>

            <div>
                @if($task->status == 'Completed')
                    <span class="badge bg-success">Completed</span>
                @elseif($task->status == 'In Progress')
                    <span class="badge bg-primary">In Progress</span>
                @else
                    <span class="badge bg-warning text-dark">Pending</span>
                @endif
            </div>

        </div>

        <hr>

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

            <div>
                <strong>Due Date:</strong>

                {{ $task->due_date
                    ? \Carbon\Carbon::parse($task->due_date)->format('d M Y')
                    : 'Not specified' }}

                @if($task->status == 'Completed')
                    <span class="badge bg-success ms-2">Completed</span>
                @elseif($task->due_date && \Carbon\Carbon::parse($task->due_date)->isPast() && !\Carbon\Carbon::parse($task->due_date)->isToday())
                    <span class="badge bg-danger ms-2">Overdue</span>
                @elseif($task->due_date && \Carbon\Carbon::parse($task->due_date)->isToday())
                    <span class="badge bg-warning text-dark ms-2">Due Today</span>
                @elseif($task->due_date)
                    <span class="badge bg-info text-dark ms-2">Upcoming</span>
                @endif
            </div>

            <div class="d-flex gap-2">

                

               

            </div>

        </div>

        <hr>

        {{-- File Attachments Section --}}

        <div class="mt-3">

            <h6 class="fw-bold mb-3">
                <i class="bi bi-paperclip"></i>
                Task Attachments
            </h6>

            <form action="{{ route('attachments.store', $task->id) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                <div class="row g-2 align-items-center">

                    <div class="col-md-8">
                        <input type="file"
                               name="attachment"
                               class="form-control"
                               accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png,.txt"
                               required>
                    </div>

                    <div class="col-md-4">
                        <button type="submit" class="btn btn-orange w-100">
                            <i class="bi bi-upload"></i>
                            Upload File
                        </button>
                    </div>

                </div>

            </form>

{{-- Display Uploaded Attachments --}}

<div class="mt-4">

    <h6 class="fw-bold mb-3">
        Uploaded Files
    </h6>

    @forelse($task->attachments as $attachment)

        <div class="d-flex justify-content-between align-items-center border rounded p-3 mb-2">

            <div>
                <i class="bi bi-file-earmark-text text-danger me-2"></i>

                <strong>
                    {{ $attachment->file_name }}
                </strong>

                <br>

                <small class="text-muted">
                    Uploaded by:
                    {{ $attachment->user->name ?? 'Unknown' }}
                </small>
            </div>

        </div>

    @empty

        <p class="text-muted">
            No files uploaded yet.
        </p>

    @endforelse

</div>

        </div>

    </div>

@empty

    <div class="task-card text-center">
        <h5>No tasks found!</h5>
        <p class="text-muted">Start by adding your first task.</p>

        <a href="{{ url('/tasks/create') }}" class="btn btn-orange">
            Add New Task
        </a>
    </div>

@endforelse

@endsection

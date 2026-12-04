
@extends('layouts.app')

@section('title', 'Employee Submitted Files')

@section('content')

<div class="container mt-4">

    {{-- Page Heading --}}
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">

        <div>
            <h2 class="mb-1">Employee Submitted Files</h2>
            <p class="text-muted mb-0">
                Manage files submitted by your employees.
            </p>
        </div>

        <a href="{{ url('/manager/dashboard') }}"
           class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            Back to Dashboard
        </a>

    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Search --}}
    <div class="task-card mb-4">

        <form action="{{ route('manager.employee-files') }}"
              method="GET">

            <div class="row align-items-end">

                <div class="col-md-8">

                    <label class="form-label fw-semibold">
                        Search Files
                    </label>

                    <input type="text"
                           name="search"
                           class="form-control"
                           placeholder="Search employee name or task title..."
                           value="{{ request('search') }}">

                </div>

                <div class="col-md-4 mt-3 mt-md-0">

                    <button type="submit" class="btn btn-orange">
                        <i class="bi bi-search me-1"></i>
                        Search
                    </button>

                    <a href="{{ route('manager.employee-files') }}"
                       class="btn btn-outline-secondary">
                        Reset
                    </a>

                </div>

            </div>

        </form>

    </div>

    {{-- Files Table --}}
    <div class="card p-3">

        <div class="d-flex justify-content-between align-items-center mb-3">

            <h5 class="mb-0">
                <i class="bi bi-folder2-open me-2"></i>
                Submitted Attachments
            </h5>

            <span class="badge bg-primary">
                {{ $attachments->total() }} Files
            </span>

        </div>

        <div class="table-responsive">

            <table class="table table-bordered table-hover align-middle">

                <thead class="table-light">

                    <tr>
                        <th>#</th>
                        <th>Employee</th>
                        <th>Task</th>
                        <th>File Name</th>
                        <th>File Size</th>
                        <th>Uploaded On</th>
                        <th>Actions</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse($attachments as $attachment)

                        <tr>

                            <td>{{ $loop->iteration + ($attachments->currentPage() - 1) * $attachments->perPage() }}</td>

                            <td>
                                <i class="bi bi-person-circle me-1"></i>
                                {{ $attachment->user->name ?? 'Unknown' }}
                            </td>

                            <td>
                                {{ $attachment->task->title ?? 'Task deleted' }}
                            </td>

                            <td>
                                <i class="bi bi-file-earmark-text text-primary me-1"></i>
                                {{ $attachment->file_name }}
                            </td>

                            <td>
                                {{ number_format($attachment->file_size / 1024, 2) }} KB
                            </td>

                            <td>
                                {{ $attachment->created_at->format('d M Y, h:i A') }}
                            </td>

                            <td>

                                <div class="d-flex gap-2">

                                    {{-- Download --}}
                                    <a href="{{ route('attachments.download', $attachment->id) }}"
                                       class="btn btn-sm btn-outline-primary">

                                        <i class="bi bi-download"></i>

                                    </a>

                                    {{-- Delete --}}
                                    <form action="{{ route('attachments.destroy', $attachment->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Are you sure you want to permanently delete this employee attachment?');">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-sm btn-danger">

                                            <i class="bi bi-trash"></i>

                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="7" class="text-center py-4">

                                <i class="bi bi-folder-x fs-2 text-muted"></i>

                                <p class="text-muted mt-2 mb-0">
                                    No employee-submitted files found.
                                </p>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- Pagination --}}
        <div class="mt-3">

            {{ $attachments->appends(request()->query())->links() }}

        </div>

    </div>

</div>

@endsection

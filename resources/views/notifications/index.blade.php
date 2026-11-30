
@extends('layouts.app')

@section('title', 'Notifications')

@section('content')

<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="page-title">
            <i class="bi bi-bell-fill me-2"></i>
            Notifications
        </h2>

        @if($unreadCount > 0)
            <form action="{{ route('notifications.read-all') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-orange">
                    <i class="bi bi-check2-all me-1"></i>
                    Mark All as Read
                </button>
            </form>
        @endif
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="task-card">

        @forelse($notifications as $notification)

            <div class="border rounded-3 p-3 mb-3
                {{ $notification->is_read ? 'bg-light' : 'border-danger' }}">

                <div class="d-flex justify-content-between align-items-start">

                    <div class="d-flex gap-3">

                        <div class="fs-3 text-danger">
                            @if($notification->type === 'task_assigned')
                                <i class="bi bi-clipboard-check"></i>
                            @elseif($notification->type === 'task_completed')
                                <i class="bi bi-check-circle-fill"></i>
                            @elseif($notification->type === 'task_deadline_reminder')
                                <i class="bi bi-clock-history"></i>
                            @elseif($notification->type === 'task_overdue')
                                <i class="bi bi-exclamation-triangle-fill"></i>
                            @else
                                <i class="bi bi-bell-fill"></i>
                            @endif
                        </div>

                        <div>
                            <h5 class="mb-1">
                                {{ $notification->title }}

                                @if(!$notification->is_read)
                                    <span class="badge bg-danger ms-2">New</span>
                                @endif
                            </h5>

                            <p class="mb-1 text-muted">
                                {{ $notification->message }}
                            </p>

                            <small class="text-secondary">
                                {{ $notification->created_at->format('d M Y, h:i A') }}
                            </small>
                        </div>

                    </div>

                    <div class="d-flex gap-2">

                        @if(!$notification->is_read)
                            <form action="{{ route('notifications.read', $notification->id) }}"
                                  method="POST">
                                @csrf

                                <button type="submit"
                                        class="btn btn-sm btn-success"
                                        title="Mark as read">
                                    <i class="bi bi-check2"></i>
                                </button>
                            </form>
                        @endif

                        <form action="{{ route('notifications.destroy', $notification->id) }}"
                              method="POST"
                              onsubmit="return confirm('Are you sure you want to delete this notification?')">

                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="btn btn-sm btn-outline-danger"
                                    title="Delete">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>

                    </div>

                </div>

            </div>

        @empty

            <div class="text-center py-5">
                <i class="bi bi-bell-slash display-3 text-muted"></i>

                <h5 class="mt-3">No Notifications Yet</h5>

                <p class="text-muted">
                    Your notifications will appear here.
                </p>
            </div>

        @endforelse

    </div>

</div>

@endsection

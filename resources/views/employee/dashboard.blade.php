
@extends('layouts.app')

@section('title', 'Employee Dashboard')

@section('content')

<div class="container mt-4">

    <h2 class="page-title mb-4">My Dashboard</h2>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Employee Analytics --}}
    <h4 class="mb-3">My Task Summary</h4>

    <div class="row">

        {{-- Total Tasks --}}
        <div class="col-md-3 mb-3">
            <div class="task-card h-100">
                <div class="dashboard-icon">
                    <i class="bi bi-list-task"></i>
                </div>
                <h6>Total Assigned Tasks</h6>
                <h3>{{ $totalTasks }}</h3>
            </div>
        </div>

        {{-- Completed Tasks --}}
        <div class="col-md-3 mb-3">
            <div class="task-card h-100">
                <div class="dashboard-icon">
                    <i class="bi bi-check-circle-fill"></i>
                </div>
                <h6>Completed Tasks</h6>
                <h3>{{ $completedTasks }}</h3>
            </div>
        </div>

        {{-- Pending Tasks --}}
        <div class="col-md-3 mb-3">
            <div class="task-card h-100">
                <div class="dashboard-icon">
                    <i class="bi bi-hourglass-split"></i>
                </div>
                <h6>Pending Tasks</h6>
                <h3>{{ $pendingTasks }}</h3>
            </div>
        </div>

        {{-- In Progress Tasks --}}
        <div class="col-md-3 mb-3">
            <div class="task-card h-100">
                <div class="dashboard-icon">
                    <i class="bi bi-arrow-repeat"></i>
                </div>
                <h6>In Progress Tasks</h6>
                <h3>{{ $inProgressTasks }}</h3>
            </div>
        </div>

    </div>

    {{-- Completion Percentage --}}
    <div class="task-card mb-4">

        <h5>My Task Completion</h5>

        <h2>{{ $completionPercentage }}%</h2>

        <div class="progress mb-2" style="height: 18px;">

            <div class="progress-bar bg-success"
                 role="progressbar"
                 style="width: {{ $completionPercentage }}%;"
                 aria-valuenow="{{ $completionPercentage }}"
                 aria-valuemin="0"
                 aria-valuemax="100">
            </div>

        </div>

        <small class="text-muted">
            {{ $completedTasks }} completed out of {{ $totalTasks }} assigned tasks
        </small>

    </div>

    {{-- Task Progress Chart --}}
    <div class="task-card mb-4">

        <h5 class="mb-3">My Task Progress Chart</h5>

        <div style="max-width: 450px; margin: auto;">
            <canvas id="employeeTaskChart"></canvas>
        </div>

    </div>

    {{-- Assigned Tasks --}}
    <h4 class="mb-3">My Assigned Tasks</h4>

    @forelse($tasks as $task)

        <div class="task-card mb-3">

            <h4>{{ $task->title }}</h4>

<div class="mb-3">
    <strong>Priority:</strong>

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
</div>

            <p>{{ $task->description }}</p>

            <form action="{{ url('/employee/tasks/' . $task->id . '/status') }}"
                  method="POST">

                @csrf

                <label><strong>Update Status:</strong></label>

                <select name="status" class="form-select mb-2">

                    <option value="Pending"
                        {{ $task->status == 'Pending' ? 'selected' : '' }}>
                        Pending
                    </option>

                    <option value="In Progress"
                        {{ $task->status == 'In Progress' ? 'selected' : '' }}>
                        In Progress
                    </option>

                    <option value="Completed"
                        {{ $task->status == 'Completed' ? 'selected' : '' }}>
                        Completed
                    </option>

                </select>

                <button type="submit" class="btn btn-orange">
                    Update Status
                </button>

            </form>

            <p class="mt-3 mb-0">
                <strong>Due Date:</strong>
                {{ $task->due_date ?? 'Not specified' }}
            </p>

        </div>

    @empty

        <div class="alert alert-info">
            No tasks assigned to you yet.
        </div>

    @endforelse

</div>

{{-- Chart.js --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const chartElement = document.getElementById('employeeTaskChart');

    new Chart(chartElement, {
        type: 'doughnut',

        data: {
            labels: ['Completed', 'Pending', 'In Progress'],

            datasets: [{
                data: [
                    @json($completedTasks),
                    @json($pendingTasks),
                    @json($inProgressTasks)
                ],

                backgroundColor: [
                    '#16a34a',
                    '#e11d48',
                    '#f59e0b'
                ],

                borderWidth: 1
            }]
        },

        options: {
            responsive: true,

            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });

});
</script>

@endsection

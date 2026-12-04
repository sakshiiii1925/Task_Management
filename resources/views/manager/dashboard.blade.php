
@extends('layouts.app')

@section('title', 'Manager Dashboard')

@section('content')

<div class="container">

    <h2 class="page-title mb-4">Manager Dashboard</h2>

    
{{-- Welcome Section --}}
<div class="manager-welcome mb-4">
    <div>
        <h3>Welcome, Manager! 👋</h3>
        <p class="mb-0">
            Here's an overview of your team's tasks and performance.
        </p>
    </div>

    <div class="manager-welcome-icon">
        <i class="bi bi-speedometer2"></i>
    </div>
</div>

{{-- Dashboard Summary --}}
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Dashboard Overview</h4>
    <small class="text-muted">Team statistics</small>
</div>

<div class="row g-3 mb-4">

    {{-- Total Employees --}}
    <div class="col-6 col-lg-3">
        <div class="task-card manager-stat-card h-100">
            <div class="manager-stat-top">
                <div class="dashboard-icon">
                    <i class="bi bi-people-fill"></i>
                </div>
                <span class="manager-stat-label">Employees</span>
            </div>
            <h3>{{ $totalEmployees }}</h3>
            <small class="text-muted">Total employees</small>
        </div>
    </div>

    {{-- Total Tasks --}}
    <div class="col-6 col-lg-3">
        <div class="task-card manager-stat-card h-100">
            <div class="manager-stat-top">
                <div class="dashboard-icon">
                    <i class="bi bi-list-task"></i>
                </div>
                <span class="manager-stat-label">Tasks</span>
            </div>
            <h3>{{ $totalTasks }}</h3>
            <small class="text-muted">Total assigned tasks</small>
        </div>
    </div>

    {{-- Completed Tasks --}}
    <div class="col-6 col-lg-3">
        <div class="task-card manager-stat-card h-100">
            <div class="manager-stat-top">
                <div class="dashboard-icon">
                    <i class="bi bi-check-circle-fill"></i>
                </div>
                <span class="manager-stat-label">Completed</span>
            </div>
            <h3>{{ $completedTasks }}</h3>
            <small class="text-muted">Completed tasks</small>
        </div>
    </div>

    {{-- Pending Tasks --}}
    <div class="col-6 col-lg-3">
        <div class="task-card manager-stat-card h-100">
            <div class="manager-stat-top">
                <div class="dashboard-icon">
                    <i class="bi bi-hourglass-split"></i>
                </div>
                <span class="manager-stat-label">Pending</span>
            </div>
            <h3>{{ $pendingTasks }}</h3>
            <small class="text-muted">Tasks waiting to start</small>
        </div>
    </div>

</div>
   

    {{-- Completion Percentage --}}
   
{{-- Overall Task Completion --}}
<div class="task-card manager-completion-card mb-4">

    <div class="d-flex justify-content-between align-items-center mb-2">
        <div>
            <h5 class="mb-1">Overall Task Completion</h5>
            <small class="text-muted">Team progress overview</small>
        </div>

        <h3 class="mb-0 text-success">{{ $completionPercentage }}%</h3>
    </div>

    <div class="progress" style="height: 11px;">
        <div class="progress-bar bg-success"
             role="progressbar"
             style="width: {{ $completionPercentage }}%;"
             aria-valuenow="{{ $completionPercentage }}"
             aria-valuemin="0"
             aria-valuemax="100">
        </div>
    </div>

    <small class="text-muted mt-2 d-block">
        {{ $completedTasks }} completed out of {{ $totalTasks }} total tasks
    </small>

</div>


   
{{-- Dashboard Charts --}}
<div class="row g-3 mb-4">

    {{-- Task Status Chart --}}
    <div class="col-lg-4">
        <div class="task-card manager-chart-card h-100">
            <h5 class="mb-1">Task Status Summary</h5>
            <small class="text-muted">Task distribution</small>

            <div class="manager-status-chart">
                <canvas id="taskStatusChart"></canvas>
            </div>
        </div>
    </div>

    {{-- Employee Performance Chart --}}
    <div class="col-lg-8">
        <div class="task-card manager-chart-card h-100">
            <h5 class="mb-1">Employee Task Performance</h5>
            <small class="text-muted">Assigned vs completed tasks</small>

            <div class="manager-performance-chart">
                <canvas id="employeePerformanceChart"></canvas>
            </div>
        </div>
    </div>

</div>


    {{-- Existing Dashboard Options --}}
   <h4 class="mb-3">Management Options</h4>

    <div class="row">

      <div class="col-md-6 col-xl-4">
           <div class="task-card manager-option-card h-100">
                <div class="dashboard-icon">
                    <i class="bi bi-people-fill"></i>
                </div>
                <h5>Manage Employees</h5>
                <p>Add and manage employees.</p>
                <div class="d-flex gap-2 flex-wrap">
                    <a href="{{ url('/manager/employees/create') }}" class="btn btn-orange">Add Employee</a>
                    <a href="{{ url('/manager/employees') }}" class="btn btn-outline-primary">View Employees</a>
                </div>
            </div>
        </div>

      <div class="col-md-6 col-xl-4">
            <div class="task-card manager-option-card h-100">
                <div class="dashboard-icon">
                    <i class="bi bi-clipboard-check-fill"></i>
                </div>
                <h5>Assign Tasks</h5>
                <p>Create tasks and assign them to employees.</p>
                <div class="d-flex gap-2 flex-wrap">
                    <a href="{{ url('/manager/tasks/create') }}" class="btn btn-orange">Assign Task</a>
                    <a href="{{ url('/manager/tasks/progress') }}" class="btn btn-outline-primary">View All Tasks</a>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-4">
            <div class="task-card manager-option-card h-100">
                <div class="dashboard-icon">
                    <i class="bi bi-graph-up-arrow"></i>
                </div>
                <h5>Task Progress</h5>
                <p>Monitor employee task progress.</p>
                <a href="{{ url('/manager/tasks/progress') }}" class="btn btn-orange">View Task Progress</a>
            </div>
        </div>
<div class="col-md-6 col-xl-4">
           <div class="task-card manager-option-card h-100">
                <div class="dashboard-icon">
                    <i class="bi bi-file-earmark-bar-graph"></i>
                </div>
                <h5>Employee Monthly Report</h5>
                <p>Generate monthly employee performance reports.</p>
                <a href="{{ route('manager.reports.employee') }}" class="btn btn-orange">Generate Report</a>
            </div>
        </div>

        <div class="col-md-6 col-xl-4">
           <div class="task-card manager-option-card h-100">
                <div class="dashboard-icon">
                    <i class="bi bi-people"></i>
                </div>
                <h5>All Employees Monthly Report</h5>
                <p>Compare monthly performance of all employees.</p>
                <a href="{{ url('/manager/reports/all-employees?month=' . now()->format('Y-m')) }}"
                   class="btn btn-orange">View All Reports</a>
            </div>
        </div>

    </div>
{{-- Employee Submitted Files --}}
<div class="col-md-6 col-xl-4">

    <div class="task-card manager-option-card h-100">

        <div class="dashboard-icon">
            <i class="bi bi-folder2-open"></i>
        </div>

        <h5>Employee Submitted Files</h5>

        <p>
            View, download and manage files submitted by employees.
        </p>

        <a href="{{ route('manager.employee-files') }}"
           class="btn btn-orange">

            <i class="bi bi-folder2-open me-1"></i>
            View Submitted Files

        </a>

    </div>

</div>
</div>

{{-- Chart.js --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // Task Status Doughnut Chart
    new Chart(document.getElementById('taskStatusChart'), {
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
                ]
            }]
        },
       options: {
    responsive: true,
    maintainAspectRatio: false,
    cutout: '68%',
    plugins: {
        legend: {
            position: 'bottom',
            labels: {
                usePointStyle: true,
                boxWidth: 8,
                padding: 12,
                font: {
                    size: 11
                }
            }
        }
    }
}
    });

    // Employee Performance Bar Chart
    new Chart(document.getElementById('employeePerformanceChart'), {
        type: 'bar',
        data: {
            labels: @json($employeePerformance->pluck('name')),
            datasets: [
                {
                    label: 'Assigned Tasks',
                    data: @json($employeePerformance->pluck('assigned_tasks_count')),
                    backgroundColor: '#e11d48'
                },
                {
                    label: 'Completed Tasks',
                    data: @json($employeePerformance->pluck('completed_tasks_count')),
                    backgroundColor: '#16a34a'
                }
            ]
        },
        options: {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
        legend: {
            position: 'bottom',
            labels: {
                usePointStyle: true,
                boxWidth: 8,
                font: {
                    size: 11
                }
            }
        }
    },
    scales: {
        y: {
            beginAtZero: true,
            ticks: {
                precision: 0
            }
        }
    }
}
    });

});
</script>

@endsection

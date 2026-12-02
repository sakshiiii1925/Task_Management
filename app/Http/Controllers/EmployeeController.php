<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class EmployeeController extends Controller
{
   
public function dashboard()
{
    // Get assigned tasks with their comments and comment authors
    $tasks = Auth::user()
    ->assignedTasks()
    ->with(['comments.user', 'attachments.user'])
    ->latest()
    ->get();
    // Task statistics
    $totalTasks = $tasks->count();

    $completedTasks = $tasks->where('status', 'Completed')->count();

    $pendingTasks = $tasks->where('status', 'Pending')->count();

    $inProgressTasks = $tasks->where('status', 'In Progress')->count();

    // Personal completion percentage
    $completionPercentage = $totalTasks > 0
        ? round(($completedTasks / $totalTasks) * 100, 2)
        : 0;

    return view('employee.dashboard', compact(
        'tasks',
        'totalTasks',
        'completedTasks',
        'pendingTasks',
        'inProgressTasks',
        'completionPercentage'
    ));
}  

public function create()
{
    return view('manager.employees.create');
}

public function store(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|string|min:8',
    ]);

    User::create([
        'name' => $validated['name'],
        'email' => $validated['email'],
        'password' => Hash::make($validated['password']),
        'role' => 'employee',
    ]);

    return redirect('/manager/employees')
        ->with('success', 'Employee created successfully!');
}
public function index(Request $request)
{
    $search = $request->search;

    $employees = User::where('role', 'employee')
        ->when($search, function ($query, $search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%");
            });
        })
        ->latest()
        ->paginate(10)
        ->withQueryString();

    return view('manager.employees.index', compact('employees', 'search'));
}

public function updateTaskStatus(Request $request, $id)
{
    $validated = $request->validate([
        'status' => 'required|in:Pending,In Progress,Completed',
    ]);

    // Find only a task assigned to the logged-in employee
    $task = Auth::user()->assignedTasks()->findOrFail($id);

    $oldStatus = $task->status;

    // Update task status
    $task->update([
        'status' => $validated['status'],
    ]);

    // Notify manager when task is completed
    if (
        $validated['status'] === 'Completed' &&
        $oldStatus !== 'Completed'
    ) {
        $manager = User::find($task->created_by);

        if ($manager && $manager->role === 'manager') {
            $manager->notifications()->create([
                'title' => 'Task Completed',
                'message' => Auth::user()->name .
                    ' has completed the task "' . $task->title . '".',
                'type' => 'task_completed',
                'task_id' => $task->id,
            ]);
        }
    }

    return redirect('/employee/dashboard')
        ->with('success', 'Task status updated successfully!');
}

public function edit($id)
{
    $employee = User::where('role', 'employee')
        ->findOrFail($id);

    return view('manager.employees.edit', compact('employee'));
}
public function update(Request $request, $id)
{
    $employee = User::where('role', 'employee')
        ->findOrFail($id);

    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email,' . $id,
    ]);

    $employee->update([
        'name' => $request->name,
        'email' => $request->email,
    ]);

    return redirect('/manager/employees')
        ->with('success', 'Employee updated successfully!');
}
public function destroy($id)
{
    $employee = User::where('role', 'employee')
        ->findOrFail($id);

    $employee->delete();

    return redirect('/manager/employees')
        ->with('success', 'Employee deleted successfully!');
}
}

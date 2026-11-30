<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Task;
use App\Models\User;

class SendTaskDeadlineNotifications extends Command
{
    protected $signature = 'tasks:send-deadline-notifications';

    protected $description = 'Send task deadline reminders and overdue notifications';

    public function handle(): int
    {
        // Find tasks due tomorrow
        $tomorrow = now()->addDay()->toDateString();

        $upcomingTasks = Task::whereDate('due_date', $tomorrow)
            ->where('status', '!=', 'Completed')
            ->get();

        foreach ($upcomingTasks as $task) {

            $employee = User::find($task->assigned_to);

            if (!$employee) {
                continue;
            }

            // Prevent duplicate reminder notifications
            $alreadyNotified = $employee->notifications()
                ->where('task_id', $task->id)
                ->where('type', 'task_deadline_reminder')
                ->exists();

            if (!$alreadyNotified) {
                $employee->notifications()->create([
                    'title' => 'Task Deadline Reminder',
                    'message' => 'Your task "' . $task->title .
                        '" is due tomorrow.',
                    'type' => 'task_deadline_reminder',
                    'task_id' => $task->id,
                ]);
            }
        }

        // Find overdue tasks
        $overdueTasks = Task::whereDate('due_date', '<', today())
            ->where('status', '!=', 'Completed')
            ->get();

        foreach ($overdueTasks as $task) {

            $employee = User::find($task->assigned_to);

            if (!$employee) {
                continue;
            }

            // Prevent duplicate overdue notifications
            $alreadyNotified = $employee->notifications()
                ->where('task_id', $task->id)
                ->where('type', 'task_overdue')
                ->exists();

            if (!$alreadyNotified) {
                $employee->notifications()->create([
                    'title' => 'Task Overdue',
                    'message' => 'Your task "' . $task->title .
                        '" is overdue. Please complete it as soon as possible.',
                    'type' => 'task_overdue',
                    'task_id' => $task->id,
                ]);
            }
        }

        $this->info('Task deadline notifications processed successfully.');

        return Command::SUCCESS;
    }
}

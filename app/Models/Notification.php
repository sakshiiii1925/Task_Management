<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'message',
        'type',
        'task_id',
        'is_read',
    ];

    protected $casts = [
        'is_read' => 'boolean',
    ];

    // Notification belongs to a user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Notification belongs to a task
    public function task()
    {
        return $this->belongsTo(Task::class);
    }
}

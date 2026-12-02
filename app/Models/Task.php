<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\TaskComment;
use App\Models\Attachment;

class Task extends Model
{
    protected $fillable = [
        'title',
        'description',
        'status',
        'priority',
        'due_date',
        'assigned_to',
        'created_by',
    ];

    // Employee assigned to this task
    public function assignedEmployee()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    // Manager who created this task
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
    // Get all comments for this task
public function comments()
{
    return $this->hasMany(TaskComment::class);
}
public function attachments()
{
    return $this->hasMany(Attachment::class);
}
}

<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Task;
use App\Models\Notification;
use App\Models\TaskComment;
use App\Models\Attachment;
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
    // Tasks assigned to this employee
public function assignedTasks()
{
    return $this->hasMany(Task::class, 'assigned_to');
}

// Tasks created by this manager
public function createdTasks()
{
    return $this->hasMany(Task::class, 'created_by');
}
// Notifications received by this user
public function notifications()
{
    return $this->hasMany(Notification::class);
}
// Get all comments written by this user
public function taskComments()
{
    return $this->hasMany(TaskComment::class);
}
public function attachments()
{
    return $this->hasMany(Attachment::class);
}
}

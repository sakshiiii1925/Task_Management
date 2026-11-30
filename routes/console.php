<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Automatically check task deadlines every day at 8:00 AM
Schedule::command('tasks:send-deadline-notifications')
    ->dailyAt('10:00');

<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Schedule fee reminders on 5th of each month
Schedule::command('fees:send-reminders')
    ->monthlyOn(5, '09:00')
    ->description('Send monthly fee reminders to members');

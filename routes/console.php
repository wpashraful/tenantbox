<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Schedule rent reminder emails to run every hour
// The command will check for each landlord:
// 1. If auto_email_enabled = true
// 2. If today matches their reminder_day setting
// 3. If current hour matches their reminder_time setting
// 4. If tenant's due date has passed
// 5. If tenant hasn't paid for current month
Schedule::command('rent:send-emails')
    ->hourly()
    ->name('send-rent-reminders')
    ->withoutOverlapping()
    ->onOneServer();

<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// The server cron runs Laravel's scheduler every minute. Two runs improve the
// chance of delivery when a member's handset is briefly unreachable. The
// BirthdayWish model prevents a duplicate birthday message on the same day.
Schedule::command('members:send-birthday-wishes')
    ->dailyAt('08:00')
    ->timezone('Africa/Accra')
    ->withoutOverlapping();

Schedule::command('members:send-birthday-wishes')
    ->dailyAt('13:00')
    ->timezone('Africa/Accra')
    ->withoutOverlapping();

// This is the application-level SQL backup. Lightsail snapshots are the
// separate full-server recovery layer for files and server configuration.
Schedule::command('system:backup-database --keep=30')
    ->dailyAt('02:00')
    ->timezone('Africa/Accra')
    ->withoutOverlapping();

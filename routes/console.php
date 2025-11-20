<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Schedule;

// Schedule lock-in expiry processing (run every hour)
Schedule::command('lockin:process-expiry')
    ->hourly()
    ->withoutOverlapping()
    ->runInBackground();

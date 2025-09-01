<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Define the schedule for running cron jobs
Schedule::command('cron:run-jobs')
    ->everyMinute()
    ->appendOutputTo(storage_path('logs/scheduler.log'))
    ->description('Run registered cron jobs that are due');

<?php

use App\Http\Controllers\CronJobController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('cron-jobs.index');
});

Route::resource('cron-jobs', CronJobController::class);
Route::get('cron-jobs/{cronJob}/logs/{logId}', [CronJobController::class, 'getLogDetails'])->name('cron-jobs.log-details');

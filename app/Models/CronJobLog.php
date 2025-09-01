<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CronJobLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'cron_job_id',
        'status_code',
        'response_body',
        'error_message',
        'execution_time',
    ];

    /**
     * Get the cron job that owns the log.
     */
    public function cronJob()
    {
        return $this->belongsTo(CronJob::class);
    }
}

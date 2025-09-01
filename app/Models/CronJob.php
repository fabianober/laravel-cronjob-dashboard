<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CronJob extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'url',
        'http_method',
        'payload',
        'headers',
        'frequency',
        'last_run',
        'active',
        'description',
    ];

    protected $casts = [
        'last_run' => 'datetime',
        'active' => 'boolean',
        'payload' => 'json',
        'headers' => 'json',
    ];

    /**
     * Get the logs for the cron job.
     */
    public function logs()
    {
        return $this->hasMany(CronJobLog::class)->latest()->limit(10);
    }

    /**
     * Get the latest log for the cron job.
     */
    public function latestLog()
    {
        return $this->hasOne(CronJobLog::class)->latest();
    }

    /**
     * Check if the cron job should run now based on its frequency.
     *
     * @return bool
     */
    public function shouldRunNow(): bool
    {
        if (!$this->active) {
            return false;
        }

        // If it's the first run or frequency is "* * * * *" (every minute)
        if ($this->last_run === null || $this->frequency === '* * * * *') {
            return true;
        }

        $cron = new \Cron\CronExpression($this->frequency);
        $previousRun = $this->last_run;
        $nextRunDate = $cron->getNextRunDate($previousRun);

        return $nextRunDate->format('Y-m-d H:i') <= now()->format('Y-m-d H:i');
    }

    /**
     * Get a human-readable description of the cron frequency.
     *
     * @return string
     */
    public function getFrequencyTextAttribute(): string
    {
        $expression = $this->frequency;

        // Common cron expressions with their text representations
        $commonExpressions = [
            '* * * * *' => 'Every minute',
            '*/5 * * * *' => 'Every 5 minutes',
            '*/10 * * * *' => 'Every 10 minutes',
            '*/15 * * * *' => 'Every 15 minutes',
            '*/30 * * * *' => 'Every 30 minutes',
            '0 * * * *' => 'Every hour',
            '0 */2 * * *' => 'Every 2 hours',
            '0 */3 * * *' => 'Every 3 hours',
            '0 */4 * * *' => 'Every 4 hours',
            '0 */6 * * *' => 'Every 6 hours',
            '0 */12 * * *' => 'Every 12 hours',
            '0 0 * * *' => 'Every day at midnight',
            '0 8 * * *' => 'Every day at 8:00 AM',
            '0 0 * * 0' => 'Every Sunday at midnight',
            '0 0 * * 1' => 'Every Monday at midnight',
            '0 0 1 * *' => 'First day of every month at midnight',
            '0 0 15 * *' => '15th day of every month at midnight',
            '0 0 1 1 *' => 'January 1st at midnight',
        ];

        if (array_key_exists($expression, $commonExpressions)) {
            return $commonExpressions[$expression];
        }

        // Parse the expression
        $parts = explode(' ', $expression);
        if (count($parts) !== 5) {
            return 'Custom schedule';
        }

        [$minute, $hour, $dayOfMonth, $month, $dayOfWeek] = $parts;

        // Try to generate a readable description
        $description = [];

        // Handle minutes
        if ($minute === '*') {
            $description[] = 'every minute';
        } elseif (preg_match('/^\*\/(\d+)$/', $minute, $matches)) {
            $description[] = "every {$matches[1]} minutes";
        } elseif (is_numeric($minute)) {
            $description[] = "at minute {$minute}";
        }

        // Handle hours
        if ($hour === '*') {
            $description[] = 'of every hour';
        } elseif (preg_match('/^\*\/(\d+)$/', $hour, $matches)) {
            $description[] = "every {$matches[1]} hours";
        } elseif (is_numeric($hour)) {
            $formattedHour = intval($hour);
            $amPm = $formattedHour >= 12 ? 'PM' : 'AM';
            $formattedHour = $formattedHour % 12;
            $formattedHour = $formattedHour === 0 ? 12 : $formattedHour;
            $description[] = "at {$formattedHour} {$amPm}";
        }

        // Handle day of month
        if ($dayOfMonth !== '*') {
            if (is_numeric($dayOfMonth)) {
                $description[] = "on the {$dayOfMonth}" . $this->getOrdinalSuffix($dayOfMonth) . " day";
            }
        }

        // Handle month
        if ($month !== '*') {
            $months = [
                1 => 'January',
                2 => 'February',
                3 => 'March',
                4 => 'April',
                5 => 'May',
                6 => 'June',
                7 => 'July',
                8 => 'August',
                9 => 'September',
                10 => 'October',
                11 => 'November',
                12 => 'December'
            ];

            if (is_numeric($month) && isset($months[(int)$month])) {
                $description[] = "of {$months[(int)$month]}";
            }
        }

        // Handle day of week
        if ($dayOfWeek !== '*') {
            $daysOfWeek = [
                0 => 'Sunday',
                1 => 'Monday',
                2 => 'Tuesday',
                3 => 'Wednesday',
                4 => 'Thursday',
                5 => 'Friday',
                6 => 'Saturday',
                7 => 'Sunday'
            ];

            if (is_numeric($dayOfWeek) && isset($daysOfWeek[(int)$dayOfWeek])) {
                if ($dayOfMonth === '*') {
                    $description[] = "on {$daysOfWeek[(int)$dayOfWeek]}";
                }
            }
        }

        if (empty($description)) {
            return 'Custom schedule';
        }

        // Capitalize the first letter
        $text = implode(' ', $description);
        return ucfirst($text);
    }

    /**
     * Get the ordinal suffix for a number (1st, 2nd, 3rd, etc.)
     *
     * @param int $number
     * @return string
     */
    private function getOrdinalSuffix(int $number): string
    {
        if (!in_array(($number % 100), [11, 12, 13])) {
            switch ($number % 10) {
                case 1:
                    return 'st';
                case 2:
                    return 'nd';
                case 3:
                    return 'rd';
            }
        }
        return 'th';
    }
}

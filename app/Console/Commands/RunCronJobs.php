<?php

namespace App\Console\Commands;

use App\Models\CronJob;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Symfony\Component\Process\Process;

class RunCronJobs extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'cron:run-jobs {--max-processes=10 : Maximum number of concurrent processes}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Run all scheduled cron jobs that are due';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Running scheduled cron jobs...');
        $maxProcesses = (int) $this->option('max-processes');
        $this->info("Maximum concurrent processes: {$maxProcesses}");

        $cronJobs = CronJob::all();
        $this->info("Found " . $cronJobs->count() . " total cron jobs in database");

        $activeCronJobs = CronJob::where('active', true)->get();
        $this->info("Found " . $activeCronJobs->count() . " active cron jobs");

        $processesStarted = 0;
        $processes = [];
        $jobsToRun = [];

        // First, identify all jobs that should run
        foreach ($activeCronJobs as $job) {
            $this->info("Checking job: {$job->name} (Frequency: {$job->frequency}, Last run: " . ($job->last_run ? $job->last_run : 'never') . ")");

            if ($job->shouldRunNow()) {
                $this->info("Job {$job->name} should run now. Adding to queue...");
                $jobsToRun[] = $job;

                // Update the last run time now to prevent duplicate runs
                $job->update(['last_run' => now()]);
            } else {
                $this->info("Job {$job->name} should NOT run now. Skipping.");
            }
        }

        $totalJobsToRun = count($jobsToRun);
        $this->info("Total jobs to run: {$totalJobsToRun}");

        // Now process the jobs with respect to max concurrent processes
        while (count($jobsToRun) > 0 || count($processes) > 0) {
            // Start new processes up to the max limit
            while (count($processes) < $maxProcesses && count($jobsToRun) > 0) {
                $job = array_shift($jobsToRun);
                $process = $this->startJobProcess($job);
                $processes[] = [
                    'process' => $process,
                    'job' => $job,
                ];
                $processesStarted++;

                $this->info("Started process {$processesStarted}/{$totalJobsToRun} for job {$job->name}");
            }

            // Check for completed processes
            foreach ($processes as $key => $data) {
                $process = $data['process'];
                $job = $data['job'];

                if (!$process->isRunning()) {
                    $exitCode = $process->getExitCode();
                    $output = $process->getOutput();
                    $errorOutput = $process->getErrorOutput();

                    if ($exitCode === 0) {
                        $this->info("Process for job {$job->name} completed successfully");
                    } else {
                        $this->error("Process for job {$job->name} failed with exit code {$exitCode}");
                        if ($errorOutput) {
                            $this->error("Error output: " . $errorOutput);
                        }
                    }

                    // Remove this process from the list
                    unset($processes[$key]);
                }
            }

            // Re-index the array after unset operations
            $processes = array_values($processes);

            // Don't hog CPU, sleep a bit between checks
            if (count($processes) >= $maxProcesses || (count($processes) > 0 && count($jobsToRun) === 0)) {
                usleep(100000); // 100ms
            }
        }

        $this->info("Completed running {$processesStarted} cron jobs.");

        return Command::SUCCESS;
    }

    /**
     * Start a subprocess to execute a single cron job
     * 
     * @param CronJob $job The job to execute
     * @return Process The process that was started
     */
    protected function startJobProcess(CronJob $job)
    {
        // Create a PHP command that will run a single job via artisan
        $cmd = [
            PHP_BINARY,
            base_path('artisan'),
            'cron:run-single-job',
            $job->id
        ];

        $process = new Process($cmd);
        $process->setTimeout(120); // 2-minute timeout, adjust as needed
        $process->start();

        $this->info("Started process for job {$job->name} (ID: {$job->id})");

        return $process;
    }
}

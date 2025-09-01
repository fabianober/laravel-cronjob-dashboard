<?php

namespace App\Console\Commands;

use App\Models\CronJob;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class RunSingleCronJob extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'cron:run-single-job {jobId}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Run a single cron job by ID';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $jobId = $this->argument('jobId');
        $job = CronJob::find($jobId);

        if (!$job) {
            $this->error("Job with ID {$jobId} not found");
            return Command::FAILURE;
        }

        $this->info("Running job: {$job->name} (ID: {$jobId})");
        $this->info("HTTP Method: {$job->http_method}, URL: {$job->url}");

        if ($job->payload) {
            $this->info("Payload: " . json_encode($job->payload));
        }

        if ($job->headers) {
            $this->info("Headers: " . json_encode($job->headers));
        }

        try {
            $method = strtolower($job->http_method ?? 'get');
            $this->info("Making {$job->http_method} request to: {$job->url}");

            // Start building the request
            $request = Http::timeout(30);

            // Add headers if specified - convert from JSON if needed
            $headers = [];
            if (!empty($job->headers)) {
                if (is_string($job->headers)) {
                    $headers = json_decode($job->headers, true) ?? [];
                } else if (is_array($job->headers)) {
                    $headers = $job->headers;
                }

                if (!empty($headers)) {
                    $this->info("Adding headers: " . json_encode($headers));
                    $request = $request->withHeaders($headers);
                }
            }

            // Get payload data - convert from JSON if needed
            $payload = [];
            if (!empty($job->payload)) {
                if (is_string($job->payload)) {
                    $payload = json_decode($job->payload, true) ?? [];
                } else if (is_array($job->payload)) {
                    $payload = $job->payload;
                }
            }

            // Execute the request with the appropriate method
            $startTime = microtime(true);

            $this->info("Using method: {$method} with payload: " . json_encode($payload));

            if ($method === 'get') {
                $response = $request->get($job->url);
            } elseif ($method === 'post') {
                $response = $request->post($job->url, $payload);
            } elseif ($method === 'put') {
                $response = $request->put($job->url, $payload);
            } elseif ($method === 'delete') {
                // For DELETE requests with payload, we need to use a different approach
                // since the delete() method doesn't accept a payload parameter
                $response = $request->send('DELETE', $job->url, [
                    'json' => $payload
                ]);
            } elseif ($method === 'patch') {
                $response = $request->patch($job->url, $payload);
            } else {
                // Default to GET if unknown method
                $response = $request->get($job->url);
            }

            $endTime = microtime(true);
            $executionTime = round(($endTime - $startTime) * 1000, 2); // in milliseconds

            $statusCode = $response->status();
            $this->info("Job {$job->name} completed with status: {$statusCode} in {$executionTime}ms");

            // Create log entry
            $job->logs()->create([
                'status_code' => $statusCode,
                'response_body' => substr($response->body(), 0, 65535), // Limit the size for database storage
                'execution_time' => $executionTime,
            ]);

            return Command::SUCCESS;
        } catch (\Exception $e) {
            $this->error("Error running job {$job->name}: {$e->getMessage()}");

            // Log the error
            $job->logs()->create([
                'error_message' => $e->getMessage(),
            ]);

            Log::error("Cron job error: {$job->name}", [
                'error' => $e->getMessage(),
                'job_id' => $job->id,
            ]);

            return Command::FAILURE;
        }
    }
}

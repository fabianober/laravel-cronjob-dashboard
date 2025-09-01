<?php

namespace Database\Seeders;

use App\Models\CronJob;
use Illuminate\Database\Seeder;

class HttpbinCronJobsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Basic HTTP methods
        $this->createBasicHttpMethodJobs();

        // Special endpoints
        $this->createSpecialEndpointJobs();

        // Delayed response endpoints
        $this->createDelayedResponseJobs();

        // Stream and misc endpoints
        $this->createStreamAndMiscJobs();
    }

    /**
     * Create cron jobs for basic HTTP methods
     */
    private function createBasicHttpMethodJobs(): void
    {
        $basicEndpoints = [
            [
                'name' => 'HttpBin GET Request',
                'url' => 'https://httpbin.org/get',
                'http_method' => 'GET',
                'payload' => json_encode(['param1' => 'value1', 'param2' => 'value2']),
                'frequency' => '*/5 * * * *', // Every 5 minutes
                'description' => 'Test GET request to httpbin.org'
            ],
            [
                'name' => 'HttpBin POST Request',
                'url' => 'https://httpbin.org/post',
                'http_method' => 'POST',
                'payload' => json_encode(['name' => 'John Doe', 'email' => 'john@example.com']),
                'frequency' => '*/10 * * * *', // Every 10 minutes
                'description' => 'Test POST request to httpbin.org'
            ],
            [
                'name' => 'HttpBin PUT Request',
                'url' => 'https://httpbin.org/put',
                'http_method' => 'PUT',
                'payload' => json_encode(['id' => 123, 'name' => 'Updated Name']),
                'frequency' => '*/15 * * * *', // Every 15 minutes
                'description' => 'Test PUT request to httpbin.org'
            ],
            [
                'name' => 'HttpBin DELETE Request',
                'url' => 'https://httpbin.org/delete',
                'http_method' => 'DELETE',
                'payload' => json_encode(['id' => 456]),
                'frequency' => '*/20 * * * *', // Every 20 minutes
                'description' => 'Test DELETE request to httpbin.org'
            ],
            [
                'name' => 'HttpBin PATCH Request',
                'url' => 'https://httpbin.org/patch',
                'http_method' => 'PATCH',
                'payload' => json_encode(['id' => 789, 'status' => 'completed']),
                'frequency' => '*/25 * * * *', // Every 25 minutes
                'description' => 'Test PATCH request to httpbin.org'
            ],
        ];

        foreach ($basicEndpoints as $endpoint) {
            CronJob::updateOrCreate(
                ['name' => $endpoint['name']],
                array_merge($endpoint, ['active' => true])
            );
        }
    }

    /**
     * Create cron jobs for special endpoints
     */
    private function createSpecialEndpointJobs(): void
    {
        $specialEndpoints = [
            [
                'name' => 'HttpBin Base64 Decode',
                'url' => 'https://httpbin.org/base64/SGVsbG8gV29ybGQh',
                'http_method' => 'GET',
                'frequency' => '0 */1 * * *', // Every hour
                'description' => 'Test base64 decode endpoint (decodes to "Hello World!")'
            ],
            [
                'name' => 'HttpBin Random Bytes',
                'url' => 'https://httpbin.org/bytes/256',
                'http_method' => 'GET',
                'frequency' => '15 */2 * * *', // Every 2 hours at 15 minutes past
                'description' => 'Get 256 random bytes'
            ],
            [
                'name' => 'HttpBin UUID Generator',
                'url' => 'https://httpbin.org/uuid',
                'http_method' => 'GET',
                'frequency' => '30 */3 * * *', // Every 3 hours at 30 minutes past
                'description' => 'Get a random UUID'
            ],
            [
                'name' => 'HttpBin Links',
                'url' => 'https://httpbin.org/links/3/0',
                'http_method' => 'GET',
                'frequency' => '45 */4 * * *', // Every 4 hours at 45 minutes past
                'description' => 'Generate a page with 3 links'
            ],
        ];

        foreach ($specialEndpoints as $endpoint) {
            CronJob::updateOrCreate(
                ['name' => $endpoint['name']],
                array_merge($endpoint, ['active' => true])
            );
        }
    }

    /**
     * Create cron jobs for delayed response endpoints
     */
    private function createDelayedResponseJobs(): void
    {
        $delayedEndpoints = [
            [
                'name' => 'HttpBin GET with Delay',
                'url' => 'https://httpbin.org/delay/2',
                'http_method' => 'GET',
                'frequency' => '*/30 * * * *', // Every 30 minutes
                'description' => 'GET request with 2-second delay'
            ],
            [
                'name' => 'HttpBin POST with Delay',
                'url' => 'https://httpbin.org/delay/3',
                'http_method' => 'POST',
                'payload' => json_encode(['test' => 'delayed post']),
                'frequency' => '5 */1 * * *', // Every hour at 5 minutes past
                'description' => 'POST request with 3-second delay'
            ],
            [
                'name' => 'HttpBin PUT with Delay',
                'url' => 'https://httpbin.org/delay/1',
                'http_method' => 'PUT',
                'payload' => json_encode(['test' => 'delayed put']),
                'frequency' => '10 */1 * * *', // Every hour at 10 minutes past
                'description' => 'PUT request with 1-second delay'
            ],
            [
                'name' => 'HttpBin DELETE with Delay',
                'url' => 'https://httpbin.org/delay/4',
                'http_method' => 'DELETE',
                'frequency' => '15 */1 * * *', // Every hour at 15 minutes past
                'description' => 'DELETE request with 4-second delay'
            ],
            [
                'name' => 'HttpBin PATCH with Delay',
                'url' => 'https://httpbin.org/delay/5',
                'http_method' => 'PATCH',
                'payload' => json_encode(['test' => 'delayed patch']),
                'frequency' => '20 */1 * * *', // Every hour at 20 minutes past
                'description' => 'PATCH request with 5-second delay'
            ],
        ];

        foreach ($delayedEndpoints as $endpoint) {
            CronJob::updateOrCreate(
                ['name' => $endpoint['name']],
                array_merge($endpoint, ['active' => true])
            );
        }
    }

    /**
     * Create cron jobs for stream and misc endpoints
     */
    private function createStreamAndMiscJobs(): void
    {
        $streamEndpoints = [
            [
                'name' => 'HttpBin Drip',
                'url' => 'https://httpbin.org/drip?duration=2&numbytes=10&code=200',
                'http_method' => 'GET',
                'frequency' => '25 */1 * * *', // Every hour at 25 minutes past
                'description' => 'Drip data over 2 seconds'
            ],
            [
                'name' => 'HttpBin Stream',
                'url' => 'https://httpbin.org/stream/5',
                'http_method' => 'GET',
                'frequency' => '30 */1 * * *', // Every hour at 30 minutes past
                'description' => 'Stream 5 JSON responses'
            ],
            [
                'name' => 'HttpBin Stream Bytes',
                'url' => 'https://httpbin.org/stream-bytes/1024',
                'http_method' => 'GET',
                'frequency' => '35 */1 * * *', // Every hour at 35 minutes past
                'description' => 'Stream 1024 bytes'
            ],
            [
                'name' => 'HttpBin Range',
                'url' => 'https://httpbin.org/range/1024',
                'http_method' => 'GET',
                'frequency' => '40 */1 * * *', // Every hour at 40 minutes past
                'description' => 'Get a range of 1024 bytes'
            ],
            [
                'name' => 'HttpBin GET with Custom Headers',
                'url' => 'https://httpbin.org/get',
                'http_method' => 'GET',
                'headers' => json_encode([
                    'X-Custom-Header' => 'Custom Value',
                    'Authorization' => 'Bearer test-token'
                ]),
                'frequency' => '45 */1 * * *', // Every hour at 45 minutes past
                'description' => 'GET request with custom headers'
            ],
        ];

        foreach ($streamEndpoints as $endpoint) {
            CronJob::updateOrCreate(
                ['name' => $endpoint['name']],
                array_merge($endpoint, ['active' => true])
            );
        }
    }
}

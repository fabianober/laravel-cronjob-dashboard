<?php

namespace App\Http\Controllers;

use App\Models\CronJob;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class CronJobController extends Controller
{
    /**
     * Display a listing of the cron jobs.
     */
    public function index(): View
    {
        $cronJobs = CronJob::with('latestLog')->latest()->get();
        return view('cron-jobs.index', compact('cronJobs'));
    }

    /**
     * Show the form for creating a new cron job.
     */
    public function create(): View
    {
        return view('cron-jobs.create');
    }

    /**
     * Store a newly created cron job in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'url' => 'required|url',
            'http_method' => 'required|string|in:GET,POST,PUT,DELETE,PATCH',
            'payload' => 'nullable|json',
            'headers' => 'nullable|json',
            'frequency' => 'required|string',
            'description' => 'nullable|string',
            'active' => 'boolean',
        ]);

        // Validate cron expression
        try {
            new \Cron\CronExpression($validated['frequency']);
        } catch (\Exception $e) {
            return back()->withErrors(['frequency' => 'Invalid cron expression format.'])->withInput();
        }

        // Validate JSON fields
        if (!empty($validated['payload'])) {
            try {
                json_decode($validated['payload'], true, 512, JSON_THROW_ON_ERROR);
            } catch (\Exception $e) {
                return back()->withErrors(['payload' => 'Invalid JSON format for payload.'])->withInput();
            }
        }

        if (!empty($validated['headers'])) {
            try {
                json_decode($validated['headers'], true, 512, JSON_THROW_ON_ERROR);
            } catch (\Exception $e) {
                return back()->withErrors(['headers' => 'Invalid JSON format for headers.'])->withInput();
            }
        }

        CronJob::create($validated);

        return redirect()->route('cron-jobs.index')
            ->with('success', 'Cron job created successfully.');
    }

    /**
     * Display the specified cron job.
     */
    public function show(CronJob $cronJob): View
    {
        // Load the job with its logs
        $cronJob->load('logs');

        return view('cron-jobs.show', compact('cronJob'));
    }

    /**
     * Show the form for editing the specified cron job.
     */
    public function edit(CronJob $cronJob): View
    {
        return view('cron-jobs.edit', compact('cronJob'));
    }

    /**
     * Update the specified cron job in storage.
     */
    public function update(Request $request, CronJob $cronJob): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'url' => 'required|url',
            'http_method' => 'required|string|in:GET,POST,PUT,DELETE,PATCH',
            'payload' => 'nullable|json',
            'headers' => 'nullable|json',
            'frequency' => 'required|string',
            'description' => 'nullable|string',
            'active' => 'boolean',
        ]);

        // Validate cron expression
        try {
            new \Cron\CronExpression($validated['frequency']);
        } catch (\Exception $e) {
            return back()->withErrors(['frequency' => 'Invalid cron expression format.'])->withInput();
        }

        // Validate JSON fields
        if (!empty($validated['payload'])) {
            try {
                json_decode($validated['payload'], true, 512, JSON_THROW_ON_ERROR);
            } catch (\Exception $e) {
                return back()->withErrors(['payload' => 'Invalid JSON format for payload.'])->withInput();
            }
        }

        if (!empty($validated['headers'])) {
            try {
                json_decode($validated['headers'], true, 512, JSON_THROW_ON_ERROR);
            } catch (\Exception $e) {
                return back()->withErrors(['headers' => 'Invalid JSON format for headers.'])->withInput();
            }
        }

        $cronJob->update($validated);

        return redirect()->route('cron-jobs.index')
            ->with('success', 'Cron job updated successfully.');
    }

    /**
     * Remove the specified cron job from storage.
     */
    public function destroy(CronJob $cronJob): RedirectResponse
    {
        $cronJob->delete();

        return redirect()->route('cron-jobs.index')
            ->with('success', 'Cron job deleted successfully.');
    }

    /**
     * Get the log details for a specific cron job log.
     */
    public function getLogDetails(CronJob $cronJob, $logId)
    {
        $log = $cronJob->logs()->findOrFail($logId);

        return response()->json([
            'id' => $log->id,
            'created_at' => $log->created_at->format('Y-m-d H:i:s'),
            'status_code' => $log->status_code,
            'execution_time' => $log->execution_time,
            'error_message' => $log->error_message,
            'response_body' => $log->response_body,
        ]);
    }
}

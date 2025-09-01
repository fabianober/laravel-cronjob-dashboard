@extends('layouts.app')

@section('content')
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-3">
            <h1 class="text-2xl font-semibold flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-700" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8v4l3 3m6 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                Cron Jobs
            </h1>
            <a href="{{ route('cron-jobs.create') }}"
                class="bg-black text-white px-4 py-2 rounded hover:bg-gray-800 transition flex items-center gap-2 text-sm font-medium">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                </svg>
                Add New Job
            </a>
        </div>

        @if(count($cronJobs) > 0)
            <div class="overflow-x-auto -mx-4 sm:-mx-6">
                <table class="min-w-full text-sm border-separate border-spacing-y-2">
                    <thead>
                        <tr class="text-left text-gray-500 uppercase text-xs tracking-wider">
                            <th class="py-2 px-3 sm:px-4">Name</th>
                            <th class="py-2 px-3 sm:px-4">URL</th>
                            <th class="py-2 px-3 sm:px-4 whitespace-nowrap">Frequency</th>
                            <th class="py-2 px-3 sm:px-4">Last Run</th>
                            <th class="py-2 px-3 sm:px-4">Status</th>
                            <th class="py-2 px-3 sm:px-4">Last Status</th>
                            <th class="py-2 px-3 sm:px-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($cronJobs as $job)
                            <tr class="bg-gray-50 hover:bg-gray-100 transition">
                                <td class="py-3 px-3 sm:px-4 font-medium text-gray-800">
                                    <a href="{{ route('cron-jobs.show', $job) }}" class="hover:text-blue-600 hover:underline">
                                        {{ $job->name }}
                                    </a>
                                </td>
                                <td class="py-3 px-3 sm:px-4">
                                    <a href="{{ $job->url }}" target="_blank"
                                        class="text-blue-600 hover:text-blue-800 hover:underline truncate block max-w-[200px]">
                                        {{ $job->url }}
                                    </a>
                                </td>
                                <td class="py-3 px-3 sm:px-4 whitespace-nowrap max-w-[120px] truncate">
                                    <span class="bg-gray-200 text-gray-700 px-2 py-0.5 rounded text-xs font-mono">
                                        {{ $job->frequency }}
                                    </span>
                                </td>
                                <td class="py-3 px-3 sm:px-4 text-gray-700">
                                    @if($job->last_run)
                                        <span title="{{ $job->last_run->format('Y-m-d H:i:s') }}">
                                            {{ $job->last_run->diffForHumans() }}
                                        </span>
                                    @else
                                        <span class="text-gray-400 italic">Never</span>
                                    @endif
                                </td>
                                <td class="py-3 px-3 sm:px-4">
                                    @if($job->active)
                                        <span class="inline-block bg-green-100 text-green-700 px-2 py-0.5 rounded text-xs font-medium">
                                            Active
                                        </span>
                                    @else
                                        <span class="inline-block bg-red-100 text-red-700 px-2 py-0.5 rounded text-xs font-medium">
                                            Inactive
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3 px-3 sm:px-4">
                                    @if($job->latestLog)
                                        @if($job->latestLog->error_message)
                                            <span class="inline-block bg-red-100 text-red-700 px-2 py-0.5 rounded text-xs font-medium"
                                                title="{{ $job->latestLog->error_message }}">
                                                Error
                                            </span>
                                        @elseif($job->latestLog->status_code)
                                            @if($job->latestLog->status_code >= 200 && $job->latestLog->status_code < 300)
                                                <span class="inline-block bg-green-100 text-green-700 px-2 py-0.5 rounded text-xs font-medium">
                                                    {{ $job->latestLog->status_code }}
                                                </span>
                                            @elseif($job->latestLog->status_code >= 300 && $job->latestLog->status_code < 400)
                                                <span class="inline-block bg-blue-100 text-blue-700 px-2 py-0.5 rounded text-xs font-medium">
                                                    {{ $job->latestLog->status_code }}
                                                </span>
                                            @elseif($job->latestLog->status_code >= 400 && $job->latestLog->status_code < 500)
                                                <span
                                                    class="inline-block bg-yellow-100 text-yellow-700 px-2 py-0.5 rounded text-xs font-medium">
                                                    {{ $job->latestLog->status_code }}
                                                </span>
                                            @else
                                                <span class="inline-block bg-red-100 text-red-700 px-2 py-0.5 rounded text-xs font-medium">
                                                    {{ $job->latestLog->status_code }}
                                                </span>
                                            @endif
                                        @else
                                            <span class="text-gray-400 italic">N/A</span>
                                        @endif
                                    @else
                                        <span class="text-gray-400 italic">N/A</span>
                                    @endif
                                </td>
                                <td class="py-3 px-3 sm:px-4">
                                    <div class="flex gap-2">
                                        <div class="flex gap-2">
                                            <a href="{{ route('cron-jobs.edit', $job) }}"
                                                class="px-2 py-1 rounded text-xs bg-gray-200 hover:bg-gray-300 text-gray-800 transition">
                                                Edit
                                            </a>
                                            <a href="{{ route('cron-jobs.show', $job) }}"
                                                class="px-2 py-1 rounded text-xs bg-blue-100 hover:bg-blue-200 text-blue-700 transition">
                                                View
                                            </a>
                                            <form action="{{ route('cron-jobs.destroy', $job) }}" method="POST"
                                                onsubmit="return confirm('Are you sure you want to delete this job?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="px-2 py-1 rounded text-xs bg-red-100 hover:bg-red-200 text-red-700 transition">
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="bg-blue-50 text-blue-800 px-6 py-4 rounded flex items-center gap-3">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-blue-500" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <div>
                    <span class="font-medium">No cron jobs found.</span>
                    <a href="{{ route('cron-jobs.create') }}" class="underline font-medium hover:text-blue-700">
                        Create your first job
                    </a>
                </div>
            </div>
        @endif
    </div>
@endsection
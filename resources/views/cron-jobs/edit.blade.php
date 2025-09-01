@extends('layouts.app')

@section('content')
    <div class="bg-white rounded-lg shadow p-6 max-w-2xl mx-auto">
        <div class="flex items-start justify-between mb-6">
            <h1 class="text-2xl font-semibold flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-700" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6 0a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                Edit Cron Job
            </h1>
            <div>
                <a href="{{ route('cron-jobs.show', $cronJob) }}" class="text-blue-600 hover:text-blue-800 text-sm">View Details</a>
            </div>
        </div>
        
        <form action="{{ route('cron-jobs.update', $cronJob) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="block text-sm font-medium mb-1 text-gray-700">Name</label>
                <input type="text" id="name" name="name" value="{{ old('name', $cronJob->name) }}" required
                    @class([
                        'w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-black',
                        'border-red-500' => $errors->has('name'),
                        'border-gray-300' => !$errors->has('name'),
                    ])
                    placeholder="Enter a descriptive name">
                @error('name')
                    <div class="text-red-600 text-xs mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label for="url" class="block text-sm font-medium mb-1 text-gray-700">URL</label>
                <input type="url" id="url" name="url" value="{{ old('url', $cronJob->url) }}" 
                    placeholder="https://example.com/api/endpoint" required
                    @class([
                        'w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-black',
                        'border-red-500' => $errors->has('url'),
                        'border-gray-300' => !$errors->has('url'),
                    ])>
                @error('url')
                    <div class="text-red-600 text-xs mt-1">{{ $message }}</div>
                @enderror
                <div class="text-xs text-gray-500 mt-1">The URL to be called when the cron job runs</div>
            </div>

            <div>
                <label for="http_method" class="block text-sm font-medium mb-1 text-gray-700">HTTP Method</label>
                <select id="http_method" name="http_method" @class([
                    'w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-black',
                    'border-red-500' => $errors->has('http_method'),
                    'border-gray-300' => !$errors->has('http_method'),
                ])>
                    <option value="GET" {{ old('http_method', $cronJob->http_method ?? 'GET') === 'GET' ? 'selected' : '' }}>GET</option>
                    <option value="POST" {{ old('http_method', $cronJob->http_method) === 'POST' ? 'selected' : '' }}>POST</option>
                    <option value="PUT" {{ old('http_method', $cronJob->http_method) === 'PUT' ? 'selected' : '' }}>PUT</option>
                    <option value="DELETE" {{ old('http_method', $cronJob->http_method) === 'DELETE' ? 'selected' : '' }}>DELETE</option>
                    <option value="PATCH" {{ old('http_method', $cronJob->http_method) === 'PATCH' ? 'selected' : '' }}>PATCH</option>
                </select>
                @error('http_method')
                    <div class="text-red-600 text-xs mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div id="payload-container">
                <label for="payload" class="block text-sm font-medium mb-1 text-gray-700">
                    Payload <span class="text-xs font-normal text-gray-500">(JSON - for POST, PUT, PATCH)</span>
                </label>
                <textarea id="payload" name="payload" rows="4" @class([
                    'w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-black font-mono text-sm',
                    'border-red-500' => $errors->has('payload'),
                    'border-gray-300' => !$errors->has('payload'),
                ]) placeholder='{"key": "value"}'>{{ old('payload', $cronJob->payload ? json_encode($cronJob->payload, JSON_PRETTY_PRINT) : '') }}</textarea>
                @error('payload')
                    <div class="text-red-600 text-xs mt-1">{{ $message }}</div>
                @enderror
                <div class="text-xs text-gray-500 mt-1">Enter a valid JSON object for the request payload</div>
            </div>

            <div id="headers-container">
                <label for="headers" class="block text-sm font-medium mb-1 text-gray-700">
                    Headers <span class="text-xs font-normal text-gray-500">(JSON - optional)</span>
                </label>
                <textarea id="headers" name="headers" rows="3" @class([
                    'w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-black font-mono text-sm',
                    'border-red-500' => $errors->has('headers'),
                    'border-gray-300' => !$errors->has('headers'),
                ]) placeholder='{"Content-Type": "application/json"}'>{{ old('headers', $cronJob->headers ? json_encode($cronJob->headers, JSON_PRETTY_PRINT) : '') }}</textarea>
                @error('headers')
                    <div class="text-red-600 text-xs mt-1">{{ $message }}</div>
                @enderror
                <div class="text-xs text-gray-500 mt-1">Enter HTTP headers as a JSON object</div>
            </div>

            <div>
                <label for="frequency" class="block text-sm font-medium mb-1 text-gray-700">
                    Frequency <span class="text-xs font-normal text-gray-500">(Cron Expression)</span>
                </label>
                <input type="text" id="frequency" name="frequency" value="{{ old('frequency', $cronJob->frequency) }}"
                    @class([
                        'w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-black font-mono',
                        'border-red-500' => $errors->has('frequency'),
                        'border-gray-300' => !$errors->has('frequency'),
                    ])
                    placeholder="* * * * *">
                @error('frequency')
                    <div class="text-red-600 text-xs mt-1">{{ $message }}</div>
                @enderror
                <div class="text-xs text-gray-500 mt-2 bg-gray-50 p-3 rounded">
                    <p class="mb-2">Use cron expression format: <code class="bg-gray-200 px-1 py-0.5 rounded">* * * * *</code> (minute hour day month weekday)</p>
                    <p class="font-medium text-gray-700 mb-1">Common examples:</p>
                    <div class="grid grid-cols-2 gap-1 text-xs">
                        <div class="flex items-center gap-2">
                            <code class="bg-gray-200 px-2 py-0.5 rounded font-mono">* * * * *</code>
                            <span class="text-gray-600">Every minute</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <code class="bg-gray-200 px-2 py-0.5 rounded font-mono">*/5 * * * *</code>
                            <span class="text-gray-600">Every 5 minutes</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <code class="bg-gray-200 px-2 py-0.5 rounded font-mono">0 * * * *</code>
                            <span class="text-gray-600">Every hour</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <code class="bg-gray-200 px-2 py-0.5 rounded font-mono">0 0 * * *</code>
                            <span class="text-gray-600">Every day at midnight</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <code class="bg-gray-200 px-2 py-0.5 rounded font-mono">0 9 * * 1-5</code>
                            <span class="text-gray-600">Weekdays at 9 AM</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <code class="bg-gray-200 px-2 py-0.5 rounded font-mono">0 0 1 * *</code>
                            <span class="text-gray-600">1st day of month</span>
                        </div>
                    </div>
                </div>
            </div>

            <div>
                <label for="description" class="block text-sm font-medium mb-1 text-gray-700">
                    Description <span class="text-xs font-normal text-gray-500">(Optional)</span>
                </label>
                <textarea id="description" name="description" rows="3"
                    @class([
                        'w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-black resize-none',
                        'border-red-500' => $errors->has('description'),
                        'border-gray-300' => !$errors->has('description'),
                    ])
                    placeholder="Describe what this cron job does (optional)">{{ old('description', $cronJob->description) }}</textarea>
                @error('description')
                    <div class="text-red-600 text-xs mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="flex items-center gap-2 bg-gray-50 p-3 rounded">
                <input type="hidden" name="active" value="0">
                <input type="checkbox" id="active" name="active" value="1" 
                    {{ old('active', $cronJob->active) == '1' ? 'checked' : '' }}
                    class="rounded border-gray-300 text-black focus:ring-black h-4 w-4">
                <label for="active" class="text-sm text-gray-800 select-none">Active</label>
                <span class="text-xs text-gray-500 ml-2">(Job will run according to schedule when active)</span>
            </div>

            <div class="flex justify-between items-center gap-4 pt-4 border-t mt-6">
                <div class="flex gap-2">
                    <a href="{{ route('cron-jobs.index') }}" 
                        class="text-gray-600 hover:text-black text-sm px-4 py-2 border border-gray-200 rounded hover:bg-gray-50 transition">
                        Cancel
                    </a>
                    <a href="{{ route('cron-jobs.show', $cronJob) }}"
                        class="text-blue-600 hover:text-blue-800 text-sm px-4 py-2 border border-blue-100 rounded bg-blue-50 hover:bg-blue-100 transition">
                        View Details
                    </a>
                </div>
                <button type="submit" 
                    class="bg-black text-white px-6 py-2 rounded hover:bg-gray-800 transition text-sm font-medium flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    Update Cron Job
                </button>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const httpMethodSelect = document.getElementById('http_method');
            const payloadContainer = document.getElementById('payload-container');
            
            // Function to toggle payload visibility based on HTTP method
            function togglePayloadVisibility() {
                const method = httpMethodSelect.value;
                if (method === 'GET' || method === 'DELETE') {
                    payloadContainer.style.display = 'none';
                } else {
                    payloadContainer.style.display = 'block';
                }
            }
            
            // Set initial visibility
            togglePayloadVisibility();
            
            // Add event listener for method changes
            httpMethodSelect.addEventListener('change', togglePayloadVisibility);
            
            // Format JSON on blur
            document.getElementById('payload').addEventListener('blur', formatJson);
            document.getElementById('headers').addEventListener('blur', formatJson);
            
            function formatJson(e) {
                const textarea = e.target;
                const value = textarea.value.trim();
                
                if (!value) return;
                
                try {
                    const jsonObj = JSON.parse(value);
                    textarea.value = JSON.stringify(jsonObj, null, 2);
                } catch (error) {
                    // Don't format if invalid JSON
                }
            }
        });
    </script>
@endsection
@extends('layouts.app')

@section('content')
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-start justify-between mb-6">
            <div>
                <h1 class="text-2xl font-semibold flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    {{ $cronJob->name }}
                </h1>
                <p class="text-sm text-gray-500 mt-1">Created: {{ $cronJob->created_at->format('Y-m-d H:i:s') }}</p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('cron-jobs.edit', $cronJob) }}" 
                    class="bg-black text-white px-4 py-2 rounded hover:bg-gray-800 transition text-sm font-medium flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                    Edit
                </a>
                <a href="{{ route('cron-jobs.index') }}" 
                    class="text-gray-600 px-4 py-2 rounded border border-gray-200 hover:bg-gray-50 transition text-sm">
                    Back
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
            <div class="bg-gray-50 p-4 rounded-lg">
                <h4 class="text-sm font-medium text-gray-700 mb-3 border-b pb-2">Details</h4>
                <dl class="space-y-3 text-sm">
                    <div class="flex justify-between items-center">
                        <dt class="text-gray-600">Status</dt>
                        <dd>
                            @if($cronJob->active)
                                <span class="inline-block bg-green-100 text-green-700 px-2 py-0.5 rounded text-xs font-medium">
                                    Active
                                </span>
                            @else
                                <span class="inline-block bg-red-100 text-red-700 px-2 py-0.5 rounded text-xs font-medium">
                                    Inactive
                                </span>
                            @endif
                        </dd>
                    </div>
                    <div class="flex justify-between items-center">
                        <dt class="text-gray-600">URL</dt>
                        <dd class="text-right max-w-xs truncate">
                            <a href="{{ $cronJob->url }}" target="_blank" 
                                class="text-blue-600 hover:text-blue-800 hover:underline">
                                {{ $cronJob->url }}
                            </a>
                        </dd>
                    </div>
                    <div class="flex justify-between items-center">
                        <dt class="text-gray-600">HTTP Method</dt>
                        <dd class="text-right font-mono bg-purple-100 text-purple-700 px-2 py-0.5 rounded text-xs">
                            {{ $cronJob->http_method ?? 'GET' }}
                        </dd>
                    </div>
                    @if($cronJob->payload)
                    <div class="flex justify-between items-center">
                        <dt class="text-gray-600">Payload</dt>
                        <dd class="text-right">
                            <button type="button" 
                                onclick="showJsonModal('Payload', {{ json_encode($cronJob->payload) }})" 
                                class="text-blue-600 hover:text-blue-800 transition focus:outline-none text-xs font-medium px-2 py-0.5 rounded bg-blue-50 hover:bg-blue-100">
                                View Payload
                            </button>
                        </dd>
                    </div>
                    @endif
                    @if($cronJob->headers)
                    <div class="flex justify-between items-center">
                        <dt class="text-gray-600">Headers</dt>
                        <dd class="text-right">
                            <button type="button" 
                                onclick="showJsonModal('Headers', {{ json_encode($cronJob->headers) }})" 
                                class="text-blue-600 hover:text-blue-800 transition focus:outline-none text-xs font-medium px-2 py-0.5 rounded bg-blue-50 hover:bg-blue-100">
                                View Headers
                            </button>
                        </dd>
                    </div>
                    @endif
                    <div class="flex justify-between items-center">
                        <dt class="text-gray-600">Frequency</dt>
                        <dd class="text-right">
                            <div class="flex justify-end mb-1">
                                <span class="font-mono bg-gray-200 px-2 py-0.5 rounded text-xs inline-block">{{ $cronJob->frequency }}</span>
                            </div>
                            <span class="text-xs text-gray-600 italic">{{ $cronJob->frequency_text }}</span>
                        </dd>
                    </div>
                    <div class="flex justify-between items-center">
                        <dt class="text-gray-600">Last Run</dt>
                        <dd class="text-right text-gray-800">
                            @if($cronJob->last_run)
                                <span title="{{ $cronJob->last_run->format('Y-m-d H:i:s') }}">
                                    {{ $cronJob->last_run->diffForHumans() }}
                                </span>
                            @else
                                <span class="text-gray-400 italic">Never</span>
                            @endif
                        </dd>
                    </div>
                    <div class="flex justify-between items-center">
                        <dt class="text-gray-600">Updated</dt>
                        <dd class="text-right text-gray-800" title="{{ $cronJob->updated_at->format('Y-m-d H:i:s') }}">
                            {{ $cronJob->updated_at->diffForHumans() }}
                        </dd>
                    </div>
                </dl>
            </div>
            <div class="bg-gray-50 p-4 rounded-lg">
                <h4 class="text-sm font-medium text-gray-700 mb-3 border-b pb-2">Description</h4>
                <div class="text-sm text-gray-700 min-h-[100px]">
                    @if($cronJob->description)
                        {{ $cronJob->description }}
                    @else
                        <div class="text-gray-400 italic">No description provided</div>
                    @endif
                </div>
            </div>
        </div>

        <div class="mb-3 flex justify-between items-center">
            <h4 class="text-sm font-medium text-gray-700">Execution Logs</h4>
            <span class="text-xs text-gray-500">Showing most recent 10 executions</span>
        </div>
        
        <div class="overflow-x-auto -mx-4 sm:-mx-6 bg-gray-50 rounded-lg">
            <table class="min-w-full text-sm">
                <thead>
                    <tr class="text-left text-gray-500 text-xs uppercase tracking-wider border-b border-gray-200">
                        <th class="py-3 px-4">Date/Time</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4">Execution Time</th>
                        <th class="py-3 px-4">Response/Error</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($cronJob->logs as $log)
                        <tr class="border-b border-gray-200 hover:bg-gray-100 transition">
                            <td class="py-3 px-4 font-medium text-gray-700">
                                {{ $log->created_at->format('Y-m-d H:i:s') }}
                            </td>
                            <td class="py-3 px-4">
                                @if($log->error_message)
                                    <span class="inline-block bg-red-100 text-red-700 px-2 py-0.5 rounded text-xs font-medium">
                                        Error
                                    </span>
                                @else
                                    <span class="inline-block bg-{{ $log->status_code < 400 ? 'green' : 'yellow' }}-100 
                                        text-{{ $log->status_code < 400 ? 'green' : 'yellow' }}-700 px-2 py-0.5 rounded text-xs font-medium">
                                        {{ $log->status_code }}
                                    </span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-gray-700">{{ $log->execution_time ? $log->execution_time . 'ms' : 'N/A' }}</td>
                            <td class="py-3 px-4">
                                @if($log->error_message)
                                    <button type="button" 
                                        onclick="fetchLogDetails('{{ route('cron-jobs.log-details', ['cronJob' => $cronJob->id, 'logId' => $log->id]) }}', 'error')" 
                                        class="text-red-600 hover:text-red-800 transition focus:outline-none text-xs font-medium px-2 py-1 rounded bg-red-50 hover:bg-red-100">
                                        View Error
                                    </button>
                                @else
                                    <button type="button" 
                                        onclick="fetchLogDetails('{{ route('cron-jobs.log-details', ['cronJob' => $cronJob->id, 'logId' => $log->id]) }}', 'response')" 
                                        class="text-blue-600 hover:text-blue-800 transition focus:outline-none text-xs font-medium px-2 py-1 rounded bg-blue-50 hover:bg-blue-100">
                                        View Response
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-6 text-center text-gray-500">
                                <div class="flex flex-col items-center justify-center space-y-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <span>No logs available yet.</span>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="flex justify-between items-center mt-6 pt-4 border-t">
            <a href="{{ route('cron-jobs.index') }}" 
                class="text-gray-600 hover:text-black text-sm px-4 py-2 border border-gray-200 rounded hover:bg-gray-50 transition">
                Back to List
            </a>
            <form action="{{ route('cron-jobs.destroy', $cronJob) }}" method="POST" 
                onsubmit="return confirm('Are you sure you want to delete this job? This action cannot be undone.');">
                @csrf
                @method('DELETE')
                <button type="submit" 
                    class="bg-red-100 text-red-700 hover:bg-red-200 transition px-4 py-2 rounded text-sm font-medium flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                    Delete Cron Job
                </button>
            </form>
        </div>
    </div>

    <!-- Modal Backdrop -->
    <div id="modal-backdrop" class="fixed inset-0 bg-black bg-opacity-50 z-40 hidden transition-opacity" onclick="closeModal()"></div>

    <!-- Modal Container -->
    <div id="modal-container" class="fixed inset-0 z-50 hidden p-4">
        <div class="hidden items-center justify-center min-h-full" id="modal-wrapper">
            <!-- Error Modal -->
            <div id="error-modal" class="modal-content hidden bg-white rounded-lg shadow-xl max-w-3xl w-full max-h-[90vh] overflow-hidden">
                <div class="flex flex-col h-full">
                    <div class="flex items-center justify-between p-4 border-b">
                        <h3 class="text-lg font-medium text-red-700 flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            Error Details
                        </h3>
                        <button type="button" onclick="closeModal()" class="text-gray-400 hover:text-gray-500">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                    <div id="error-modal-content" class="p-4 overflow-auto flex-grow">
                        <div class="flex justify-center items-center h-full">
                            <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-red-700"></div>
                        </div>
                    </div>
                    <div class="border-t p-4 flex justify-end">
                        <button type="button" onclick="closeModal()" class="px-4 py-2 bg-gray-200 text-gray-800 rounded hover:bg-gray-300 transition text-sm">
                            Close
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Response Modal -->
            <div id="response-modal" class="modal-content hidden bg-white rounded-lg shadow-xl max-w-3xl w-full max-h-[90vh] overflow-hidden">
                <div class="flex flex-col h-full">
                    <div class="flex items-center justify-between p-4 border-b">
                        <h3 class="text-lg font-medium text-blue-700 flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            Response Details
                        </h3>
                        <button type="button" onclick="closeModal()" class="text-gray-400 hover:text-gray-500">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                    <div id="response-modal-content" class="p-4 overflow-auto flex-grow">
                        <div class="flex justify-center items-center h-full">
                            <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-700"></div>
                        </div>
                    </div>
                    <div class="border-t p-4 flex justify-end">
                        <button type="button" onclick="closeModal()" class="px-4 py-2 bg-gray-200 text-gray-800 rounded hover:bg-gray-300 transition text-sm">
                            Close
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- JSON Data Modal -->
            <div id="json-modal" class="modal-content hidden bg-white rounded-lg shadow-xl max-w-2xl w-full max-h-[90vh] overflow-hidden">
                <div class="flex flex-col h-full">
                    <div class="flex items-center justify-between p-4 border-b">
                        <h3 id="json-modal-title" class="text-lg font-medium text-gray-800 flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" />
                            </svg>
                            JSON Data
                        </h3>
                        <button type="button" onclick="closeModal()" class="text-gray-400 hover:text-gray-500">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                    <div id="json-modal-content" class="p-4 overflow-auto flex-grow">
                        <div class="bg-gray-50 rounded-lg border border-gray-200">
                            <pre class="p-4 text-xs text-gray-700 overflow-auto whitespace-pre-wrap"></pre>
                        </div>
                    </div>
                    <div class="border-t p-4 flex justify-end">
                        <button type="button" onclick="closeModal()" class="px-4 py-2 bg-gray-200 text-gray-800 rounded hover:bg-gray-300 transition text-sm">
                            Close
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function fetchLogDetails(url, type) {
            // Show the appropriate modal with loading state
            if (type === 'error') {
                openModal('error-modal');
            } else {
                openModal('response-modal');
            }
            
            // Get the content container
            const contentContainer = document.getElementById(type + '-modal-content');
            
            // Show loading spinner
            contentContainer.innerHTML = `
                <div class="flex justify-center items-center h-full">
                    <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-${type === 'error' ? 'red' : 'blue'}-700"></div>
                </div>
            `;
            
            // Fetch the log details
            fetch(url)
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(data => {
                    // Build the HTML content based on the response
                    let html = `
                        <div class="mb-3 text-sm">
                            <div class="flex flex-wrap gap-4 mb-3">
                                <div>
                                    <span class="text-gray-500 block">Date/Time:</span>
                                    <span class="font-medium">${data.created_at}</span>
                                </div>
                    `;
                    
                    if (type === 'response') {
                        html += `
                            <div>
                                <span class="text-gray-500 block">Status Code:</span>
                                <span class="font-medium">${data.status_code}</span>
                            </div>
                        `;
                    }
                    
                    html += `
                            <div>
                                <span class="text-gray-500 block">Execution Time:</span>
                                <span class="font-medium">${data.execution_time ? data.execution_time + 'ms' : 'N/A'}</span>
                            </div>
                        </div>
                    </div>
                    `;
                    
                    if (type === 'error') {
                        html += `
                            <div class="bg-red-50 rounded-lg border border-red-100">
                                <pre class="p-4 text-xs text-red-700 overflow-auto whitespace-pre-wrap">${data.error_message}</pre>
                            </div>
                        `;
                    } else {
                        html += `
                            <div class="bg-blue-50 rounded-lg border border-blue-100">
                                <pre class="p-4 text-xs text-gray-700 overflow-auto whitespace-pre-wrap">${data.response_body}</pre>
                            </div>
                        `;
                    }
                    
                    // Update the modal content
                    contentContainer.innerHTML = html;
                })
                .catch(error => {
                    console.error('Error fetching log details:', error);
                    contentContainer.innerHTML = `
                        <div class="text-center text-red-600 p-4">
                            <p>Error loading details. Please try again.</p>
                        </div>
                    `;
                });
        }
        
        function showJsonModal(title, jsonData) {
            // Set the modal title
            document.getElementById('json-modal-title').innerText = title;
            
            // Format the JSON data
            let formattedJson = '';
            try {
                // If it's already an object, stringify it with formatting
                if (typeof jsonData === 'object') {
                    formattedJson = JSON.stringify(jsonData, null, 4);
                } else {
                    // If it's a string, parse it to an object and then stringify with formatting
                    formattedJson = JSON.stringify(JSON.parse(jsonData), null, 4);
                }
            } catch (e) {
                console.error('Error formatting JSON:', e);
                formattedJson = 'Invalid JSON data';
            }
            
            // Update the modal content
            const preElement = document.querySelector('#json-modal-content pre');
            preElement.textContent = formattedJson;
            
            // Open the modal
            openModal('json-modal');
        }
        
        function openModal(modalId) {
            // Hide all modal contents first
            document.querySelectorAll('.modal-content').forEach(modal => {
                modal.classList.add('hidden');
            });
            
            // Show the specific modal
            const modal = document.getElementById(modalId);
            if (modal) {
                modal.classList.remove('hidden');
            }
            
            // Show backdrop and container
            document.getElementById('modal-backdrop').classList.remove('hidden');
            document.getElementById('modal-container').classList.remove('hidden');
            
            // Show and make modal wrapper flex
            const wrapper = document.getElementById('modal-wrapper');
            wrapper.classList.remove('hidden');
            wrapper.classList.add('flex');
            
            // Prevent body scrolling
            document.body.style.overflow = 'hidden';
            
            // Add escape key listener
            document.addEventListener('keydown', handleEscKey);
        }
        
        function closeModal() {
            // Hide backdrop and container
            document.getElementById('modal-backdrop').classList.add('hidden');
            document.getElementById('modal-container').classList.add('hidden');
            
            // Hide modal wrapper and remove flex
            const wrapper = document.getElementById('modal-wrapper');
            wrapper.classList.add('hidden');
            wrapper.classList.remove('flex');
            
            // Enable body scrolling
            document.body.style.overflow = '';
            
            // Remove escape key listener
            document.removeEventListener('keydown', handleEscKey);
        }
        
        function handleEscKey(e) {
            if (e.key === 'Escape') {
                closeModal();
            }
        }
    </script>
@endsection
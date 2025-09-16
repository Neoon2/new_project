@extends('admin.layouts.app')

@php
    $activeRoute = 'admin.activitylogs';
@endphp

@section('content')
    <!-- Activity Logs Content -->
    <div class="space-y-6">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="text-2xl font-bold text-gray-900 mb-2">Activity Logs</h2>
                <p class="text-gray-600">View all system activities and changes</p>
            </div>
            <div class="flex space-x-2">
                <button onclick="clearOldLogs()" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg text-sm">
                    <i class="fas fa-trash mr-2"></i>Clear Old Logs
                </button>
                <button onclick="refreshLogs()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm">
                    <i class="fas fa-sync-alt mr-2"></i>Refresh
                </button>
            </div>
        </div>

        <!-- Filters -->
        <div class="card p-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Action</label>
                    <select id="actionFilter" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                        <option value="">All Actions</option>
                        @foreach($actions as $action)
                            <option value="{{ $action }}">{{ ucfirst($action) }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Model Type</label>
                    <select id="modelTypeFilter" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                        <option value="">All Types</option>
                        @foreach($modelTypes as $modelType)
                            <option value="{{ $modelType }}">{{ class_basename($modelType) }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Date From</label>
                    <input type="date" id="dateFromFilter" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Date To</label>
                    <input type="date" id="dateToFilter" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                </div>
            </div>
            <div class="mt-4 flex space-x-2">
                <button onclick="applyFilters()" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm">
                    <i class="fas fa-filter mr-2"></i>Apply Filters
                </button>
                <button onclick="clearFilters()" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg text-sm">
                    <i class="fas fa-times mr-2"></i>Clear Filters
                </button>
            </div>
        </div>

        <!-- Activity Logs Table -->
        <div class="card p-6">
            <div class="overflow-x-auto overflow-y-auto max-h-96">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50 sticky top-0 z-10">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider bg-gray-50">User</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider bg-gray-50">Action</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider bg-gray-50">Details</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider bg-gray-50">Date & Time</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider bg-gray-50">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider bg-gray-50">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($activityLogs as $log)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div>
                                        <div class="text-sm font-medium text-gray-900">
                                            {{ $log->user ? $log->user->name : 'System' }}
                                        </div>
                                        <div class="text-sm text-gray-500">
                                            {{ $log->user ? ucfirst($log->user->user_type ?? 'User') : 'System' }}
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <i class="{{ $log->action_icon }} text-gray-400 mr-2"></i>
                                        <span class="text-sm text-gray-900">{{ ucfirst($log->action) }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-900">
                                    <div class="max-w-xs truncate" title="{{ $log->description }}">
                                        {{ $log->description }}
                                    </div>
                                    @if($log->model_type)
                                        <div class="text-xs text-gray-500 mt-1">
                                            {{ class_basename($log->model_type) }} #{{ $log->model_id }}
                                        </div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $log->created_at->format('M j, Y g:i A') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-{{ $log->status_color }}-100 text-{{ $log->status_color }}-800">
                                        {{ ucfirst($log->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <button onclick="viewLogDetails({{ $log->id }})" class="text-blue-600 hover:text-blue-900 mr-3">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button onclick="deleteLog({{ $log->id }})" class="text-red-600 hover:text-red-900">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-4 text-center text-gray-500">
                                    <div class="flex flex-col items-center justify-center py-8">
                                        <i class="fas fa-history text-4xl text-gray-300 mb-4"></i>
                                        <p class="text-lg font-medium">No activity logs found</p>
                                        <p class="text-sm">Activity logs will appear here as actions are performed</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <div class="mt-4">
                {{ $activityLogs->links() }}
            </div>
        </div>
    </div>

    <!-- Activity Log Details Modal -->
    <div id="logDetailsModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
        <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-medium text-gray-900">Activity Log Details</h3>
                    <button onclick="closeLogDetailsModal()" class="text-gray-400 hover:text-gray-600">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
                <div id="logDetailsContent">
                    <!-- Content will be loaded here -->
                </div>
            </div>
        </div>
    </div>

    <script>
        function applyFilters() {
            const action = document.getElementById('actionFilter').value;
            const modelType = document.getElementById('modelTypeFilter').value;
            const dateFrom = document.getElementById('dateFromFilter').value;
            const dateTo = document.getElementById('dateToFilter').value;
            
            const params = new URLSearchParams();
            if (action) params.append('action', action);
            if (modelType) params.append('model_type', modelType);
            if (dateFrom) params.append('date_from', dateFrom);
            if (dateTo) params.append('date_to', dateTo);
            
            window.location.href = '{{ route("admin.activitylogs") }}?' + params.toString();
        }

        function clearFilters() {
            document.getElementById('actionFilter').value = '';
            document.getElementById('modelTypeFilter').value = '';
            document.getElementById('dateFromFilter').value = '';
            document.getElementById('dateToFilter').value = '';
            window.location.href = '{{ route("admin.activitylogs") }}';
        }

        function refreshLogs() {
            window.location.reload();
        }

        function clearOldLogs() {
            if (confirm('Are you sure you want to clear logs older than 30 days? This action cannot be undone.')) {
                fetch('{{ route("admin.activitylogs.clear") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ days: 30 })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert(data.message);
                        window.location.reload();
                    } else {
                        alert('Error clearing logs');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error clearing logs');
                });
            }
        }

        function viewLogDetails(logId) {
            fetch(`{{ route("admin.activitylogs.show", ":id") }}`.replace(':id', logId))
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const log = data.data;
                        const content = `
                            <div class="space-y-4">
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">User</label>
                                        <p class="mt-1 text-sm text-gray-900">${log.user ? log.user.name : 'System'}</p>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Action</label>
                                        <p class="mt-1 text-sm text-gray-900">${log.action}</p>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Model Type</label>
                                        <p class="mt-1 text-sm text-gray-900">${log.model_type || 'N/A'}</p>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Model ID</label>
                                        <p class="mt-1 text-sm text-gray-900">${log.model_id || 'N/A'}</p>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Status</label>
                                        <p class="mt-1 text-sm text-gray-900">${log.status}</p>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">IP Address</label>
                                        <p class="mt-1 text-sm text-gray-900">${log.ip_address || 'N/A'}</p>
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Description</label>
                                    <p class="mt-1 text-sm text-gray-900">${log.description}</p>
                                </div>
                                ${log.old_values ? `
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Old Values</label>
                                    <pre class="mt-1 text-xs text-gray-900 bg-gray-100 p-2 rounded">${JSON.stringify(log.old_values, null, 2)}</pre>
                                </div>
                                ` : ''}
                                ${log.new_values ? `
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">New Values</label>
                                    <pre class="mt-1 text-xs text-gray-900 bg-gray-100 p-2 rounded">${JSON.stringify(log.new_values, null, 2)}</pre>
                                </div>
                                ` : ''}
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">User Agent</label>
                                    <p class="mt-1 text-xs text-gray-900">${log.user_agent || 'N/A'}</p>
                                </div>
                            </div>
                        `;
                        document.getElementById('logDetailsContent').innerHTML = content;
                        document.getElementById('logDetailsModal').classList.remove('hidden');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error loading log details');
                });
        }

        function closeLogDetailsModal() {
            document.getElementById('logDetailsModal').classList.add('hidden');
        }

        function deleteLog(logId) {
            if (confirm('Are you sure you want to delete this activity log?')) {
                fetch(`{{ route("admin.activitylogs.destroy", ":id") }}`.replace(':id', logId), {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        window.location.reload();
                    } else {
                        alert('Error deleting log');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error deleting log');
                });
            }
        }

        // Close modal when clicking outside
        document.getElementById('logDetailsModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeLogDetailsModal();
            }
        });
    </script>
@endsection
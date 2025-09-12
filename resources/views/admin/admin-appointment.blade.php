@extends('admin.layouts.app')

@php
$activeRoute = 'admin.appointment';
@endphp

@section('content')
<!-- Appointments Content -->
<div class="space-y-6">
    <div>
        <h2 class="text-2xl font-bold text-gray-900 mb-2">Appointments</h2>
        <p class="text-gray-600">Manage all massage appointments</p>
    </div>

    <!-- Status Tabs -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200">
        <div class="border-b border-gray-200">
            <nav class="-mb-px flex space-x-8 px-6" aria-label="Tabs">
                <button onclick="switchTab('upcoming')" id="tab-upcoming" class="appointment-tab border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm transition-colors">
                    <div class="flex items-center">
                        <div class="w-2 h-2 bg-yellow-400 rounded-full mr-2"></div>
                        Upcoming
                        <span class="ml-2 bg-yellow-100 text-yellow-800 text-xs font-medium px-2.5 py-0.5 rounded-full">{{ $statusCounts['upcoming'] }}</span>
                    </div>
                </button>
                <button onclick="switchTab('confirmed')" id="tab-confirmed" class="appointment-tab border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm transition-colors">
                    <div class="flex items-center">
                        <div class="w-2 h-2 bg-blue-400 rounded-full mr-2"></div>
                        On Going Session
                        <span class="ml-2 bg-blue-100 text-blue-800 text-xs font-medium px-2.5 py-0.5 rounded-full">{{ $statusCounts['confirmed'] }}</span>
                    </div>
                </button>
                <button onclick="switchTab('cancelled')" id="tab-cancelled" class="appointment-tab border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm transition-colors">
                    <div class="flex items-center">
                        <div class="w-2 h-2 bg-red-400 rounded-full mr-2"></div>
                        Cancelled
                        <span class="ml-2 bg-red-100 text-red-800 text-xs font-medium px-2.5 py-0.5 rounded-full">{{ $statusCounts['cancelled'] }}</span>
                    </div>
                </button>
                <button onclick="switchTab('completed')" id="tab-completed" class="appointment-tab border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm transition-colors">
                    <div class="flex items-center">
                        <div class="w-2 h-2 bg-green-400 rounded-full mr-2"></div>
                        Completed
                        <span class="ml-2 bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded-full">{{ $statusCounts['completed'] }}</span>
                    </div>
                </button>
            </nav>
        </div>

        <!-- Tab Content -->
        <div class="p-6">
            <!-- Upcoming Appointments -->
            <div id="content-upcoming" class="tab-content">
                <div class="max-h-[500px] overflow-y-auto border border-gray-200 rounded-lg">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50 sticky top-0 z-10">
                            <tr>
                                <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider sm:px-6 bg-gray-50 border-b border-gray-200">Customer</th>
                                <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider sm:px-6 bg-gray-50 border-b border-gray-200">Service</th>
                                <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider sm:px-6 bg-gray-50 border-b border-gray-200">Therapist</th>
                                <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider sm:px-6 bg-gray-50 border-b border-gray-200">Date & Time</th>
                                <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider sm:px-6 bg-gray-50 border-b border-gray-200">Status</th>
                                <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider sm:px-6 bg-gray-50 border-b border-gray-200">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($appointmentsByStatus['upcoming'] as $appointment)
                            <tr>
                                <td class="px-3 py-4 whitespace-nowrap sm:px-6">
                                    <div class="flex items-center">
                                        <div class="ml-2 sm:ml-4">
                                            <div class="text-xs sm:text-sm font-medium text-gray-900">{{ $appointment['name'] }}</div>
                                            <div class="text-xs text-gray-500">{{ 'A-' . $appointment['id'] }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-3 py-4 whitespace-nowrap sm:px-6">
                                    <div class="text-xs sm:text-sm text-gray-900">{{ $appointment['service'] }}</div>
                                    <div class="text-xs text-gray-500">{{ $appointment['hours'] * 60 }} min</div>
                                </td>
                                <td class="px-3 py-4 whitespace-nowrap text-xs sm:text-sm text-gray-900 sm:px-6">{{ 'Ms. ' . $appointment['therapist'] }}</td>
                                <td class="px-3 py-4 whitespace-nowrap text-xs sm:text-sm text-gray-900 sm:px-6">
                                    <div>{{ \Carbon\Carbon::parse($appointment['date'])->format('M d, Y') }}</div>
                                    <div class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($appointment['time'])->format('g:i A') }}</div>
                                </td>
                                <td class="px-3 py-4 whitespace-nowrap sm:px-6">
                                    <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full border bg-yellow-100 text-yellow-800 border-yellow-200">
                                        Pending
                                    </span>
                                </td>
                                <td class="px-3 py-4 whitespace-nowrap text-xs sm:text-sm font-medium sm:px-6">
                                    <div class="flex flex-col sm:flex-row sm:space-x-2 space-y-1 sm:space-y-0">
                                        <button onclick="viewAppointment({{ $appointment['id'] }})" class="text-blue-600 hover:text-blue-900 bg-blue-50 hover:bg-blue-100 px-2 py-1 rounded border border-blue-200 transition-colors">View</button>
                                        <button onclick="confirmAppointment({{ $appointment['id'] }})" class="text-green-600 hover:text-green-900 bg-green-50 hover:bg-green-100 px-2 py-1 rounded border border-green-200 transition-colors">Accept</button>
                                        <button onclick="cancelAppointment({{ $appointment['id'] }})" class="text-red-600 hover:text-red-900 bg-red-50 hover:bg-red-100 px-2 py-1 rounded border border-red-200 transition-colors">Cancel</button>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                    <div class="flex flex-col items-center">
                                        <svg class="w-12 h-12 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                        </svg>
                                        <p class="text-sm">No upcoming appointments</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Confirmed Appointments -->
            <div id="content-confirmed" class="tab-content hidden">
                <div class="max-h-[500px] overflow-y-auto border border-gray-200 rounded-lg">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50 sticky top-0 z-10">
                            <tr>
                                <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider sm:px-6 bg-gray-50 border-b border-gray-200">Customer</th>
                                <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider sm:px-6 bg-gray-50 border-b border-gray-200">Service</th>
                                <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider sm:px-6 bg-gray-50 border-b border-gray-200">Therapist</th>
                                <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider sm:px-6 bg-gray-50 border-b border-gray-200">Date & Time</th>
                                <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider sm:px-6 bg-gray-50 border-b border-gray-200">Status</th>
                                <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider sm:px-6 bg-gray-50 border-b border-gray-200">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($appointmentsByStatus['confirmed'] as $appointment)
                            <tr>
                                <td class="px-3 py-4 whitespace-nowrap sm:px-6">
                                    <div class="flex items-center">
                                        <div class="ml-2 sm:ml-4">
                                            <div class="text-xs sm:text-sm font-medium text-gray-900">{{ $appointment['name'] }}</div>
                                            <div class="text-xs text-gray-500">{{ 'A-' . $appointment['id'] }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-3 py-4 whitespace-nowrap sm:px-6">
                                    <div class="text-xs sm:text-sm text-gray-900">{{ $appointment['service'] }}</div>
                                    <div class="text-xs text-gray-500">{{ $appointment['hours'] * 60 }} min</div>
                                </td>
                                <td class="px-3 py-4 whitespace-nowrap text-xs sm:text-sm text-gray-900 sm:px-6">{{ 'Ms. ' . $appointment['therapist'] }}</td>
                                <td class="px-3 py-4 whitespace-nowrap text-xs sm:text-sm text-gray-900 sm:px-6">
                                    <div>{{ \Carbon\Carbon::parse($appointment['date'])->format('M d, Y') }}</div>
                                    <div class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($appointment['time'])->format('g:i A') }}</div>
                                </td>
                                <td class="px-3 py-4 whitespace-nowrap sm:px-6">
                                    <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full border bg-blue-100 text-blue-800 border-blue-200">
                                        On Going Session
                                    </span>
                                </td>
                                <td class="px-3 py-4 whitespace-nowrap text-xs sm:text-sm font-medium sm:px-6">
                                    <div class="flex flex-col sm:flex-row sm:space-x-2 space-y-1 sm:space-y-0">
                                        <button onclick="viewAppointment({{ $appointment['id'] }})" class="text-blue-600 hover:text-blue-900 bg-blue-50 hover:bg-blue-100 px-2 py-1 rounded border border-blue-200 transition-colors">View</button>
                                        <button onclick="completeAppointment({{ $appointment['id'] }})" class="text-green-600 hover:text-green-900 bg-green-50 hover:bg-green-100 px-2 py-1 rounded border border-green-200 transition-colors">Mark as Complete</button>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                    <div class="flex flex-col items-center">
                                        <svg class="w-12 h-12 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        <p class="text-sm">No ongoing sessions</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Cancelled Appointments -->
            <div id="content-cancelled" class="tab-content hidden">
                <div class="max-h-[500px] overflow-y-auto border border-gray-200 rounded-lg">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50 sticky top-0 z-10">
                            <tr>
                                <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider sm:px-6 bg-gray-50 border-b border-gray-200">Customer</th>
                                <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider sm:px-6 bg-gray-50 border-b border-gray-200">Service</th>
                                <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider sm:px-6 bg-gray-50 border-b border-gray-200">Therapist</th>
                                <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider sm:px-6 bg-gray-50 border-b border-gray-200">Date & Time</th>
                                <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider sm:px-6 bg-gray-50 border-b border-gray-200">Status</th>
                                <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider sm:px-6 bg-gray-50 border-b border-gray-200">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($appointmentsByStatus['cancelled'] as $appointment)
                            <tr>
                                <td class="px-3 py-4 whitespace-nowrap sm:px-6">
                                    <div class="flex items-center">
                                        <div class="ml-2 sm:ml-4">
                                            <div class="text-xs sm:text-sm font-medium text-gray-900">{{ $appointment['name'] }}</div>
                                            <div class="text-xs text-gray-500">{{ 'A-' . $appointment['id'] }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-3 py-4 whitespace-nowrap sm:px-6">
                                    <div class="text-xs sm:text-sm text-gray-900">{{ $appointment['service'] }}</div>
                                    <div class="text-xs text-gray-500">{{ $appointment['hours'] * 60 }} min</div>
                                </td>
                                <td class="px-3 py-4 whitespace-nowrap text-xs sm:text-sm text-gray-900 sm:px-6">{{ 'Ms. ' . $appointment['therapist'] }}</td>
                                <td class="px-3 py-4 whitespace-nowrap text-xs sm:text-sm text-gray-900 sm:px-6">
                                    <div>{{ \Carbon\Carbon::parse($appointment['date'])->format('M d, Y') }}</div>
                                    <div class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($appointment['time'])->format('g:i A') }}</div>
                                </td>
                                <td class="px-3 py-4 whitespace-nowrap sm:px-6">
                                    <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full border bg-red-100 text-red-800 border-red-200">
                                        Cancelled
                                    </span>
                                </td>
                                <td class="px-3 py-4 whitespace-nowrap text-xs sm:text-sm font-medium sm:px-6">
                                    <div class="flex flex-col sm:flex-row sm:space-x-2 space-y-1 sm:space-y-0">
                                        <button onclick="viewAppointment({{ $appointment['id'] }})" class="text-blue-600 hover:text-blue-900 bg-blue-50 hover:bg-blue-100 px-2 py-1 rounded border border-blue-200 transition-colors">View</button>
                                        <button onclick="reactivateAppointment({{ $appointment['id'] }})" class="text-green-600 hover:text-green-900 bg-green-50 hover:bg-green-100 px-2 py-1 rounded border border-green-200 transition-colors">Reactivate</button>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                    <div class="flex flex-col items-center">
                                        <svg class="w-12 h-12 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        <p class="text-sm">No cancelled appointments</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Completed Appointments -->
            <div id="content-completed" class="tab-content hidden">
                <div class="max-h-[500px] overflow-y-auto border border-gray-200 rounded-lg">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50 sticky top-0 z-10">
                            <tr>
                                <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider sm:px-6 bg-gray-50 border-b border-gray-200">Customer</th>
                                <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider sm:px-6 bg-gray-50 border-b border-gray-200">Service</th>
                                <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider sm:px-6 bg-gray-50 border-b border-gray-200">Therapist</th>
                                <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider sm:px-6 bg-gray-50 border-b border-gray-200">Date & Time</th>
                                <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider sm:px-6 bg-gray-50 border-b border-gray-200">Status</th>
                                <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider sm:px-6 bg-gray-50 border-b border-gray-200">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($appointmentsByStatus['completed'] as $appointment)
                            <tr>
                                <td class="px-3 py-4 whitespace-nowrap sm:px-6">
                                    <div class="flex items-center">
                                        <div class="ml-2 sm:ml-4">
                                            <div class="text-xs sm:text-sm font-medium text-gray-900">{{ $appointment['name'] }}</div>
                                            <div class="text-xs text-gray-500">{{ 'A-' . $appointment['id'] }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-3 py-4 whitespace-nowrap sm:px-6">
                                    <div class="text-xs sm:text-sm text-gray-900">{{ $appointment['service'] }}</div>
                                    <div class="text-xs text-gray-500">{{ $appointment['hours'] * 60 }} min</div>
                                </td>
                                <td class="px-3 py-4 whitespace-nowrap text-xs sm:text-sm text-gray-900 sm:px-6">{{ 'Ms. ' . $appointment['therapist'] }}</td>
                                <td class="px-3 py-4 whitespace-nowrap text-xs sm:text-sm text-gray-900 sm:px-6">
                                    <div>{{ \Carbon\Carbon::parse($appointment['date'])->format('M d, Y') }}</div>
                                    <div class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($appointment['time'])->format('g:i A') }}</div>
                                </td>
                                <td class="px-3 py-4 whitespace-nowrap sm:px-6">
                                    <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full border bg-green-100 text-green-800 border-green-200">
                                        Completed
                                    </span>
                                </td>
                                <td class="px-3 py-4 whitespace-nowrap text-xs sm:text-sm font-medium sm:px-6">
                                    <div class="flex flex-col sm:flex-row sm:space-x-2 space-y-1 sm:space-y-0">
                                        <button onclick="viewAppointment({{ $appointment['id'] }})" class="text-blue-600 hover:text-blue-900 bg-blue-50 hover:bg-blue-100 px-2 py-1 rounded border border-blue-200 transition-colors">View</button>
                                        <button onclick="generateInvoice({{ $appointment['id'] }})" class="text-purple-600 hover:text-purple-900 bg-purple-50 hover:bg-purple-100 px-2 py-1 rounded border border-purple-200 transition-colors">Invoice</button>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                    <div class="flex flex-col items-center">
                                        <svg class="w-12 h-12 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        <p class="text-sm">No completed appointments</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Appointment Detail Modal -->
<div id="appointmentModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 h-full w-full hidden z-50 flex items-center justify-center">
    <div class="relative mx-auto p-6 border max-w-4xl w-11/12 max-h-[90vh] shadow-lg rounded-lg bg-white">
        <div>
            <!-- Modal Header -->
            <div class="flex items-center justify-between pb-3 border-b">
                <h3 class="text-lg font-semibold text-gray-900">Appointment Details</h3>
                <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600 text-2xl font-bold">&times;</button>
            </div>
            
            <!-- Modal Body -->
            <div class="mt-4 space-y-4 overflow-y-auto max-h-[70vh]" id="appointmentDetails">
                <!-- Content will be populated by JavaScript -->
            </div>
        </div>
    </div>
</div>

<script>
// Appointment data for JavaScript access
const appointments = @json($appointments);
const appointmentsByStatus = @json($appointmentsByStatus);

// Tab switching functionality
function switchTab(tabName) {
    // Remove active class from all tabs
    document.querySelectorAll('.appointment-tab').forEach(tab => {
        tab.classList.remove('border-blue-500', 'text-blue-600');
        tab.classList.add('border-transparent', 'text-gray-500');
    });
    
    // Hide all tab content
    document.querySelectorAll('.tab-content').forEach(content => {
        content.classList.add('hidden');
    });
    
    // Activate selected tab
    const activeTab = document.getElementById(`tab-${tabName}`);
    activeTab.classList.remove('border-transparent', 'text-gray-500');
    activeTab.classList.add('border-blue-500', 'text-blue-600');
    
    // Show selected content
    document.getElementById(`content-${tabName}`).classList.remove('hidden');
}

// Initialize with upcoming tab active
document.addEventListener('DOMContentLoaded', function() {
    switchTab('upcoming');
});

// Appointment actions
function confirmAppointment(appointmentId) {
    if (confirm('Are you sure you want to confirm this appointment?')) {
        // Update appointment status to confirmed
        updateAppointmentStatus(appointmentId, 'confirmed');
    }
}

function cancelAppointment(appointmentId) {
    if (confirm('Are you sure you want to cancel this appointment?')) {
        // Update appointment status to cancelled
        updateAppointmentStatus(appointmentId, 'cancelled');
    }
}

function completeAppointment(appointmentId) {
    if (confirm('Mark this appointment as completed?')) {
        // Update appointment status to completed
        updateAppointmentStatus(appointmentId, 'completed');
    }
}

function reactivateAppointment(appointmentId) {
    if (confirm('Reactivate this appointment? It will be moved to pending status.')) {
        // Update appointment status to pending
        updateAppointmentStatus(appointmentId, 'pending');
    }
}

function generateInvoice(appointmentId) {
    // Generate invoice for completed appointment
    alert('Invoice generation feature will be implemented soon.');
}

function updateAppointmentStatus(appointmentId, newStatus) {
    // Create a form and submit it
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = `{{ url('/admin/appointments') }}/${appointmentId}/status`;
    
    // Add CSRF token
    const csrfToken = document.querySelector('meta[name="csrf-token"]');
    if (csrfToken) {
        const csrfInput = document.createElement('input');
        csrfInput.type = 'hidden';
        csrfInput.name = '_token';
        csrfInput.value = csrfToken.getAttribute('content');
        form.appendChild(csrfInput);
    } else {
        // Fallback: get CSRF token from Laravel
        const token = '{{ csrf_token() }}';
        const csrfInput = document.createElement('input');
        csrfInput.type = 'hidden';
        csrfInput.name = '_token';
        csrfInput.value = token;
        form.appendChild(csrfInput);
    }
    
    // Add method override for PUT request
    const methodInput = document.createElement('input');
    methodInput.type = 'hidden';
    methodInput.name = '_method';
    methodInput.value = 'PUT';
    form.appendChild(methodInput);
    
    // Add status input
    const statusInput = document.createElement('input');
    statusInput.type = 'hidden';
    statusInput.name = 'status';
    statusInput.value = newStatus;
    form.appendChild(statusInput);
    
    // Submit form
    document.body.appendChild(form);
    form.submit();
}

function viewAppointment(appointmentId) {
    const appointment = appointments.find(app => app.id === appointmentId);
    if (!appointment) {
        alert('Appointment not found');
        return;
    }
    
    // Format the appointment time
    const appointmentDate = new Date(appointment.date + ' ' + appointment.time);
    const appointmentTime = appointmentDate.toLocaleString('en-US', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: 'numeric',
        minute: '2-digit',
        hour12: true
    });
    
    // Format the created date
    const createdDate = new Date(appointment.created_at).toLocaleString('en-US', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: 'numeric',
        minute: '2-digit',
        hour12: true
    });
    
    // Status badge styling with updated colors
    const statusClasses = {
        'confirmed': 'bg-blue-100 text-blue-800 border-blue-200',
        'pending': 'bg-yellow-100 text-yellow-800 border-yellow-200',
        'cancelled': 'bg-red-100 text-red-800 border-red-200',
        'completed': 'bg-green-100 text-green-800 border-green-200'
    };
    const statusClass = statusClasses[appointment.status.toLowerCase()] || 'bg-gray-100 text-gray-800 border-gray-200';
    
    // Status display names
    const statusNames = {
        'confirmed': 'On Going Session',
        'pending': 'Pending',
        'cancelled': 'Cancelled',
        'completed': 'Completed'
    };
    const statusName = statusNames[appointment.status.toLowerCase()] || appointment.status;
    
    // Populate modal content
    document.getElementById('appointmentDetails').innerHTML = `
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="space-y-3">
                 <div class="bg-gray-100 p-3 rounded-lg ">
                    <h4 class="font-semibold text-gray-700 mb-2">Customer Information</h4>
                    <p><span class="font-medium">Name:</span> ${appointment.name}</p>
                    <p><span class="font-medium">Email:</span> ${appointment.email || 'N/A'}</p>
                    <p><span class="font-medium">Phone:</span> ${appointment.phone || 'N/A'}</p>
                    <p><span class="font-medium">Appointment ID:</span> A-${appointment.id}</p>
                </div>
                
                <div class="bg-gray-100 p-3 rounded-lg">
                    <h4 class="font-semibold text-gray-700 mb-2">Service Details</h4>
                    <p><span class="font-medium">Service:</span> ${appointment.service}</p>
                    <p><span class="font-medium">Duration:</span> ${appointment.hours * 60} minutes</p>
                    <p><span class="font-medium">Price:</span> ₱${appointment.price ? Number(appointment.price).toFixed(2) : '0.00'}</p>
                    <p><span class="font-medium">Therapist:</span> Ms. ${appointment.therapist}</p>
                </div>
            </div>
            
            <div class="space-y-3">
                <div class="bg-gray-100 p-3 rounded-lg">
                    <h4 class="font-semibold text-gray-700 mb-2">Appointment Schedule</h4>
                    <p><span class="font-medium">Date & Time:</span> ${appointmentTime}</p>
                    <p><span class="font-medium">Branch:</span> ${appointment.branch || 'Main Branch'}</p>
                    <p><span class="font-medium">Service Type:</span> ${appointment.service_type ? appointment.service_type.charAt(0).toUpperCase() + appointment.service_type.slice(1) : 'Clinic'}</p>
                </div>
                
                <div class="bg-gray-100 p-3 rounded-lg">
                    <h4 class="font-semibold text-gray-700 mb-2">Status & Tracking</h4>
                    <p><span class="font-medium">Status:</span> 
                        <span class="px-2 py-1 text-xs font-semibold rounded-full border ${statusClass}">
                            ${statusName}
                        </span>
                    </p>
                    <p><span class="font-medium">Booked On:</span> ${createdDate}</p>
                </div>
                
                ${appointment.notes ? `
                <div class="bg-gray-100 p-3 rounded-lg">
                    <h4 class="font-semibold text-gray-700 mb-2">Special Notes</h4>
                    <p class="text-sm text-gray-600">${appointment.notes}</p>
                </div>
                ` : ''}
            </div>
        </div>
        
        ${appointment.address ? `
        <div class="mt-4 bg-blue-50 p-3 rounded-lg">
            <h4 class="font-semibold text-blue-700 mb-2">Service Address</h4>
            <p class="text-sm text-blue-600">${appointment.address}</p>
        </div>
        ` : ''}
    `;
    
    // Show modal
    document.getElementById('appointmentModal').classList.remove('hidden');
}

function closeModal() {
    document.getElementById('appointmentModal').classList.add('hidden');
}

// Close modal when clicking outside
document.getElementById('appointmentModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeModal();
    }
});

// Close modal with Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeModal();
    }
});
</script>
@endsection
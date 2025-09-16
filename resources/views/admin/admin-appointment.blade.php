@extends('admin.layouts.app')

@php
$activeRoute = 'admin.appointment';
@endphp

@section('content')
<style>
/* Popup Notice Animations */
.popup-overlay {
    backdrop-filter: blur(4px);
}

.popup-overlay.show .popup-content {
    transform: scale(1);
    opacity: 1;
}

.popup-content {
    transform: scale(0.95);
    opacity: 0;
    transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
}

/* Button type styling for different popup types */
.popup-danger #confirmBtn {
    background-color: #dc2626;
}

.popup-danger #confirmBtn:hover {
    background-color: #b91c1c;
}

.popup-warning #confirmBtn {
    background-color: #d97706;
}

.popup-warning #confirmBtn:hover {
    background-color: #b45309;
}

.popup-success #confirmBtn {
    background-color: #059669;
}

.popup-success #confirmBtn:hover {
    background-color: #047857;
}

/* Enhanced button hover effects */
.action-btn {
    transition: all 0.2s ease-in-out;
}

.action-btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
}

/* Custom Scrollbar Styling for Appointment Sections */
.appointment-scroll {
    scrollbar-width: thin;
    scrollbar-color: #cbd5e1 #f1f5f9;
    scroll-behavior: smooth;
}

.appointment-scroll::-webkit-scrollbar {
    width: 8px;
}

.appointment-scroll::-webkit-scrollbar-track {
    background: #f1f5f9;
    border-radius: 4px;
}

.appointment-scroll::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 4px;
    transition: background-color 0.2s ease;
}

.appointment-scroll::-webkit-scrollbar-thumb:hover {
    background: #94a3b8;
}

.appointment-scroll::-webkit-scrollbar-thumb:active {
    background: #64748b;
}

/* Fade effect for scrollable content */
.scroll-fade {
    position: relative;
}

.scroll-fade::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    height: 20px;
    background: linear-gradient(transparent, rgba(255, 255, 255, 0.8));
    pointer-events: none;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.scroll-fade.has-scroll::after {
    opacity: 1;
}

/* Responsive tab navigation */
@media (max-width: 768px) {
    .tab-navigation {
        overflow-x: auto;
        scrollbar-width: none;
        -ms-overflow-style: none;
    }
    
    .tab-navigation::-webkit-scrollbar {
        display: none;
    }
    
    .appointment-tab {
        flex-shrink: 0;
        min-width: 120px;
    }
}

/* Responsive table styles */
@media (max-width: 1024px) {
    .responsive-table {
        overflow-x: auto;
    }
    
    .responsive-table table {
        min-width: 800px;
    }
}

@media (max-width: 768px) {
    .responsive-table table {
        min-width: 600px;
    }
    
    .responsive-table th,
    .responsive-table td {
        padding: 8px 4px !important;
        font-size: 0.75rem !important;
    }
    
    .action-buttons {
        flex-direction: column;
        gap: 4px;
    }
    
    .action-buttons button {
        padding: 4px 8px;
        font-size: 0.7rem;
    }
}

@media (max-width: 480px) {
    .responsive-table table {
        min-width: 500px;
    }
    
    .responsive-table th,
    .responsive-table td {
        padding: 6px 2px !important;
        font-size: 0.7rem !important;
    }
}
</style>

<!-- Appointments Content -->
<div class="space-y-4 sm:space-y-6">
    <div class="px-4 sm:px-0">
        <h2 class="text-xl sm:text-2xl font-bold text-gray-900 mb-2">Appointments</h2>
        <p class="text-sm sm:text-base text-gray-600">Manage all massage appointments</p>
    </div>

    <!-- Status Tabs -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 mx-4 sm:mx-0">
        <div class="border-b border-gray-200">
            <nav class="tab-navigation -mb-px flex space-x-4 sm:space-x-8 px-4 sm:px-6 overflow-x-auto" aria-label="Tabs">
                <button onclick="switchTab('upcoming')" id="tab-upcoming" class="appointment-tab border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-3 sm:py-4 px-1 border-b-2 font-medium text-xs sm:text-sm transition-colors flex-shrink-0">
                    <div class="flex items-center">
                        <div class="w-2 h-2 bg-yellow-400 rounded-full mr-2"></div>
                        <span class="hidden sm:inline">Upcoming</span>
                        <span class="sm:hidden">Up</span>
                        <span class="ml-1 sm:ml-2 bg-yellow-100 text-yellow-800 text-xs font-medium px-1.5 sm:px-2.5 py-0.5 rounded-full">{{ $statusCounts['upcoming'] }}</span>
                    </div>
                </button>
                <button onclick="switchTab('confirmed')" id="tab-confirmed" class="appointment-tab border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-3 sm:py-4 px-1 border-b-2 font-medium text-xs sm:text-sm transition-colors flex-shrink-0">
                    <div class="flex items-center">
                        <div class="w-2 h-2 bg-blue-400 rounded-full mr-2"></div>
                        <span class="hidden sm:inline">On Going Session</span>
                        <span class="sm:hidden">Active</span>
                        <span class="ml-1 sm:ml-2 bg-blue-100 text-blue-800 text-xs font-medium px-1.5 sm:px-2.5 py-0.5 rounded-full">{{ $statusCounts['confirmed'] }}</span>
                    </div>
                </button>
                <button onclick="switchTab('cancelled')" id="tab-cancelled" class="appointment-tab border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-3 sm:py-4 px-1 border-b-2 font-medium text-xs sm:text-sm transition-colors flex-shrink-0">
                    <div class="flex items-center">
                        <div class="w-2 h-2 bg-red-400 rounded-full mr-2"></div>
                        <span class="hidden sm:inline">Cancelled</span>
                        <span class="sm:hidden">Cancel</span>
                        <span class="ml-1 sm:ml-2 bg-red-100 text-red-800 text-xs font-medium px-1.5 sm:px-2.5 py-0.5 rounded-full">{{ $statusCounts['cancelled'] }}</span>
                    </div>
                </button>
                <button onclick="switchTab('completed')" id="tab-completed" class="appointment-tab border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-3 sm:py-4 px-1 border-b-2 font-medium text-xs sm:text-sm transition-colors flex-shrink-0">
                    <div class="flex items-center">
                        <div class="w-2 h-2 bg-green-400 rounded-full mr-2"></div>
                        <span class="hidden sm:inline">Completed</span>
                        <span class="sm:hidden">Done</span>
                        <span class="ml-1 sm:ml-2 bg-green-100 text-green-800 text-xs font-medium px-1.5 sm:px-2.5 py-0.5 rounded-full">{{ $statusCounts['completed'] }}</span>
                    </div>
                </button>
            </nav>
        </div>

        <!-- Tab Content -->
        <div class="p-3 sm:p-6">
            <!-- Upcoming Appointments -->
            <div id="content-upcoming" class="tab-content">
                <div class="responsive-table">
                    <div class="max-h-[400px] sm:max-h-[500px] overflow-y-auto border border-gray-200 rounded-lg appointment-scroll scroll-fade" id="upcoming-scroll">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50 sticky top-0 z-10">
                                <tr>
                                    <th class="px-2 sm:px-3 lg:px-6 py-2 sm:py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider bg-gray-50 border-b border-gray-200">Customer</th>
                                    <th class="px-2 sm:px-3 lg:px-6 py-2 sm:py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider bg-gray-50 border-b border-gray-200">Service</th>
                                    <th class="px-2 sm:px-3 lg:px-6 py-2 sm:py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider bg-gray-50 border-b border-gray-200 hidden sm:table-cell">Therapist</th>
                                    <th class="px-2 sm:px-3 lg:px-6 py-2 sm:py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider bg-gray-50 border-b border-gray-200">Date & Time</th>
                                    <th class="px-2 sm:px-3 lg:px-6 py-2 sm:py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider bg-gray-50 border-b border-gray-200 hidden md:table-cell">Status</th>
                                    <th class="px-2 sm:px-3 lg:px-6 py-2 sm:py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider bg-gray-50 border-b border-gray-200">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($appointmentsByStatus['upcoming'] as $appointment)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-2 sm:px-3 lg:px-6 py-3 sm:py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="ml-1 sm:ml-2 lg:ml-4">
                                                <div class="text-xs sm:text-sm font-medium text-gray-900">{{ $appointment['name'] }}</div>
                                                <div class="text-xs text-gray-500">{{ 'A-' . $appointment['id'] }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-2 sm:px-3 lg:px-6 py-3 sm:py-4 whitespace-nowrap">
                                        <div class="text-xs sm:text-sm text-gray-900">{{ $appointment['service'] }}</div>
                                        <div class="text-xs text-gray-500">{{ $appointment['hours'] * 60 }} min</div>
                                        <div class="text-xs text-gray-500 sm:hidden">Ms. {{ $appointment['therapist'] }}</div>
                                    </td>
                                    <td class="px-2 sm:px-3 lg:px-6 py-3 sm:py-4 whitespace-nowrap text-xs sm:text-sm text-gray-900 hidden sm:table-cell">{{ 'Ms. ' . $appointment['therapist'] }}</td>
                                    <td class="px-2 sm:px-3 lg:px-6 py-3 sm:py-4 whitespace-nowrap text-xs sm:text-sm text-gray-900">
                                        <div>{{ \Carbon\Carbon::parse($appointment['date'])->format('M d, Y') }}</div>
                                        <div class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($appointment['time'])->format('g:i A') }}</div>
                                    </td>
                                    <td class="px-2 sm:px-3 lg:px-6 py-3 sm:py-4 whitespace-nowrap hidden md:table-cell">
                                        <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full border bg-yellow-100 text-yellow-800 border-yellow-200">
                                            Pending
                                        </span>
                                    </td>
                                    <td class="px-2 sm:px-3 lg:px-6 py-3 sm:py-4 whitespace-nowrap text-xs font-medium">
                                        <div class="action-buttons flex flex-col sm:flex-row gap-1 sm:gap-2">
                                            <button onclick="viewAppointment({{ $appointment['id'] }})" class="text-blue-600 hover:text-blue-900 bg-blue-50 hover:bg-blue-100 px-2 py-1 rounded border border-blue-200 transition-colors text-xs">View</button>
                                            <button onclick="confirmAppointment({{ $appointment['id'] }})" class="text-green-600 hover:text-green-900 bg-green-50 hover:bg-green-100 px-2 py-1 rounded border border-green-200 transition-colors text-xs">Accept</button>
                                            <button onclick="cancelAppointment({{ $appointment['id'] }})" class="text-red-600 hover:text-red-900 bg-red-50 hover:bg-red-100 px-2 py-1 rounded border border-red-200 transition-colors text-xs">Cancel</button>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                        <div class="flex flex-col items-center">
                                            <svg class="w-8 h-8 sm:w-12 sm:h-12 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                            </svg>
                                            <p class="text-xs sm:text-sm">No upcoming appointments</p>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Confirmed Appointments -->
            <div id="content-confirmed" class="tab-content hidden">
                <div class="max-h-[500px] overflow-y-auto border border-gray-200 rounded-lg appointment-scroll scroll-fade" id="confirmed-scroll">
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
                <div class="max-h-[500px] overflow-y-auto border border-gray-200 rounded-lg appointment-scroll scroll-fade" id="cancelled-scroll">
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
                <div class="max-h-[500px] overflow-y-auto border border-gray-200 rounded-lg appointment-scroll scroll-fade" id="completed-scroll">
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

<!-- Popup Notice Modal -->
<div id="popupNotice" class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm h-full w-full hidden z-[9999] flex items-center justify-center popup-overlay">
    <div class="relative mx-auto p-6 border max-w-md w-11/12 shadow-2xl rounded-xl bg-white popup-content transform scale-95 opacity-0 transition-all duration-300">
        <!-- Popup Header -->
        <div class="flex items-center justify-between pb-4 border-b border-gray-200">
            <div class="flex items-center space-x-3">
                <i id="popupIcon" class="fas fa-info-circle text-blue-500 text-xl"></i>
                <h3 id="popupTitle" class="text-lg font-semibold text-gray-900">Confirmation</h3>
            </div>
            <button onclick="hidePopupNotice()" class="text-gray-400 hover:text-gray-600 text-xl font-bold transition-colors duration-200">&times;</button>
        </div>
        
        <!-- Popup Body -->
        <div class="mt-4 mb-6">
            <p id="popupMessage" class="text-gray-700 leading-relaxed">Are you sure you want to proceed with this action?</p>
        </div>
        
        <!-- Popup Actions -->
        <div class="flex justify-end space-x-3">
            <button id="cancelBtn" onclick="hidePopupNotice()" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300 transition-colors duration-200 font-medium">
                Cancel
            </button>
            <button id="confirmBtn" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors duration-200 font-medium">
                Confirm
            </button>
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
    // Hide all tab contents
    const tabContents = document.querySelectorAll('.tab-content');
    tabContents.forEach(content => content.classList.add('hidden'));
    
    // Remove active class from all tabs
    const tabs = document.querySelectorAll('.appointment-tab');
    tabs.forEach(tab => {
        tab.classList.remove('border-blue-500', 'text-blue-600');
        tab.classList.add('border-transparent', 'text-gray-500');
    });
    
    // Activate selected tab
    const activeTab = document.getElementById(`tab-${tabName}`);
    activeTab.classList.remove('border-transparent', 'text-gray-500');
    activeTab.classList.add('border-blue-500', 'text-blue-600');
    
    // Show selected content
    document.getElementById(`content-${tabName}`).classList.remove('hidden');
    
    // Save current tab to localStorage
    localStorage.setItem('adminAppointmentActiveTab', tabName);
}

// Initialize with saved tab or default to confirmed
document.addEventListener('DOMContentLoaded', function() {
    const savedTab = localStorage.getItem('adminAppointmentActiveTab') || 'confirmed';
    switchTab(savedTab);
    initializeScrollEffects();
});

// Initialize scroll effects for fade animation
function initializeScrollEffects() {
    const scrollContainers = ['upcoming-scroll', 'confirmed-scroll', 'cancelled-scroll', 'completed-scroll'];
    
    scrollContainers.forEach(containerId => {
        const container = document.getElementById(containerId);
        if (container) {
            // Check if content is scrollable and add fade effect
            function checkScrollable() {
                if (container.scrollHeight > container.clientHeight) {
                    container.classList.add('has-scroll');
                } else {
                    container.classList.remove('has-scroll');
                }
            }
            
            // Initial check
            checkScrollable();
            
            // Add scroll event listener for smooth scrolling effects
            container.addEventListener('scroll', function() {
                // Optional: Add scroll-based animations here
                const scrollPercentage = (container.scrollTop / (container.scrollHeight - container.clientHeight)) * 100;
                
                // Fade effect based on scroll position
                if (scrollPercentage > 90) {
                    container.classList.remove('has-scroll');
                } else {
                    container.classList.add('has-scroll');
                }
            });
            
            // Re-check when content might change
            const observer = new MutationObserver(checkScrollable);
            observer.observe(container, { childList: true, subtree: true });
        }
    });
}

// Appointment actions with popup integration
function confirmAppointment(appointmentId) {
    updateAppointmentStatus(appointmentId, 'confirmed');
}

function cancelAppointment(appointmentId) {
    updateAppointmentStatus(appointmentId, 'cancelled');
}

function completeAppointment(appointmentId) {
    updateAppointmentStatus(appointmentId, 'completed');
}

function reactivateAppointment(appointmentId) {
    updateAppointmentStatus(appointmentId, 'pending');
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
    
    // Calculate pricing - Match customer booking summary logic
    const hours = parseInt(appointment.hours) || 0;
    const pax = parseInt(appointment.pax) || 1;
    
    // Pricing logic: ₱1000 base service + ₱500 surcharge if exceeding 2 hours
    let totalCost = 1000; // Base service cost
    
    // Add ₱500 surcharge if booking exceeds 2 hours
    if (hours > 2) {
        totalCost += 500;
    }
    
    // Format currency
    const formatCurrency = (amount) => `₱${amount.toLocaleString('en-PH')}`;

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
                    <p><span class="font-medium">Duration:</span> ${appointment.hours} hours</p>
                    <p><span class="font-medium">Pax:</span> ${appointment.pax || 1} person(s)</p>
                    <p><span class="font-medium">Therapist:</span> Ms. ${appointment.therapist}</p>
                </div>
                
                <div class="bg-gray-100 p-3 rounded-lg">
                    <h4 class="font-semibold text-gray-700 mb-2">Payment Details</h4>
                    <p><span class="font-medium">Base Service:</span> ₱1,000</p>
                    ${hours > 2 ? `<p><span class="font-medium">Duration (${hours}h):</span> ₱500</p>` : ''}
                    <p class="border-t pt-2 mt-2"><span class="font-bold text-lg">Total Amount:</span> <span class="font-bold text-lg text-green-600">${formatCurrency(totalCost)}</span></p>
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

// Popup Notice System
function showPopupNotice(title, message, type = 'info', confirmCallback = null, cancelCallback = null) {
    const popup = document.getElementById('popupNotice');
    const popupTitle = document.getElementById('popupTitle');
    const popupMessage = document.getElementById('popupMessage');
    const popupIcon = document.getElementById('popupIcon');
    const confirmBtn = document.getElementById('confirmBtn');
    const cancelBtn = document.getElementById('cancelBtn');
    
    // Set content
    popupTitle.textContent = title;
    popupMessage.textContent = message;
    
    // Set icon and styling based on type
    const iconClasses = {
        'info': 'fas fa-info-circle text-blue-500',
        'warning': 'fas fa-exclamation-triangle text-yellow-500',
        'danger': 'fas fa-exclamation-circle text-red-500',
        'success': 'fas fa-check-circle text-green-500'
    };
    
    const popupContainer = popup.querySelector('.popup-content').parentElement;
    
    // Remove existing type classes
    popupContainer.classList.remove('popup-danger', 'popup-warning', 'popup-success', 'popup-info');
    
    // Add appropriate type class
    popupContainer.classList.add(`popup-${type}`);
    
    popupIcon.className = iconClasses[type] || iconClasses['info'];
    
    // Handle buttons
    if (confirmCallback) {
        confirmBtn.style.display = 'inline-block';
        confirmBtn.onclick = () => {
            confirmCallback();
            hidePopupNotice();
        };
    } else {
        confirmBtn.style.display = 'none';
    }
    
    if (cancelCallback) {
        cancelBtn.onclick = () => {
            cancelCallback();
            hidePopupNotice();
        };
    } else {
        cancelBtn.onclick = hidePopupNotice;
    }
    
    // Show popup with animation
    popup.classList.remove('hidden');
    setTimeout(() => {
        popup.classList.add('show');
    }, 10);
}

function hidePopupNotice() {
    const popup = document.getElementById('popupNotice');
    popup.classList.remove('show');
    setTimeout(() => {
        popup.classList.add('hidden');
    }, 300);
}

// Enhanced appointment status update with popup confirmation
function updateAppointmentStatus(appointmentId, newStatus) {
    const statusMessages = {
        'confirmed': {
            title: 'Confirm Appointment',
            message: 'Are you sure you want to confirm this appointment? The customer will be notified.',
            type: 'info'
        },
        'cancelled': {
            title: 'Cancel Appointment',
            message: 'Are you sure you want to cancel this appointment? This action cannot be undone.',
            type: 'warning'
        },
        'completed': {
            title: 'Complete Appointment',
            message: 'Mark this appointment as completed? The customer will be notified.',
            type: 'success'
        },
        'pending': {
            title: 'Reactivate Appointment',
            message: 'Reactivate this appointment and set it back to pending status?',
            type: 'info'
        }
    };
    
    const statusConfig = statusMessages[newStatus];
    if (!statusConfig) return;
    
    showPopupNotice(
        statusConfig.title,
        statusConfig.message,
        statusConfig.type,
        () => {
            // Confirm callback - submit the form
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = `/admin/appointments/${appointmentId}/status`;
            
            // Add CSRF token
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            const csrfInput = document.createElement('input');
            csrfInput.type = 'hidden';
            csrfInput.name = '_token';
            csrfInput.value = csrfToken;
            form.appendChild(csrfInput);
            
            // Add method override
            const methodInput = document.createElement('input');
            methodInput.type = 'hidden';
            methodInput.name = '_method';
            methodInput.value = 'PUT';
            form.appendChild(methodInput);
            
            // Add status
            const statusInput = document.createElement('input');
            statusInput.type = 'hidden';
            statusInput.name = 'status';
            statusInput.value = newStatus;
            form.appendChild(statusInput);
            
            document.body.appendChild(form);
            form.submit();
        }
    );
}

// Delete appointment with popup confirmation
function deleteAppointment(appointmentId) {
    showPopupNotice(
        'Delete Appointment',
        'Are you sure you want to delete this appointment? This action cannot be undone and all data will be permanently removed.',
        'danger',
        () => {
            // Confirm callback - submit delete form
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = `/admin/appointments/${appointmentId}`;
            
            // Add CSRF token
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            const csrfInput = document.createElement('input');
            csrfInput.type = 'hidden';
            csrfInput.name = '_token';
            csrfInput.value = csrfToken;
            form.appendChild(csrfInput);
            
            // Add method override
            const methodInput = document.createElement('input');
            methodInput.type = 'hidden';
            methodInput.name = '_method';
            methodInput.value = 'DELETE';
            form.appendChild(methodInput);
            
            document.body.appendChild(form);
            form.submit();
        }
    );
}

// Close popup with Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        hidePopupNotice();
    }
});
</script>
@endsection
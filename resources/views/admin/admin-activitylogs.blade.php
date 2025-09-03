@extends('admin.layouts.app')

@php
    $activeRoute = 'admin.activitylogs';
@endphp

@section('content')
    <!-- History Logs Content -->
    <div class="space-y-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-900 mb-2">Activity Logs</h2>
            <p class="text-gray-600">View all system activities and changes</p>
        </div>

        <!-- History Logs Table -->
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
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div>
                                    <div class="text-sm font-medium text-gray-900">Juana Dela Cruz</div>
                                    <div class="text-sm text-gray-500">Operator</div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Updated Service</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Changed price for Swedish Massage</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">2025-07-28 09:15 AM</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                    Success
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div>
                                    <div class="text-sm font-medium text-gray-900">Rico Mendoza</div>
                                    <div class="text-sm text-gray-500">Operator</div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Deleted Appointment</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Removed booking #A-2302</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">2025-07-28 08:50 AM</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                    Deleted
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div>
                                    <div class="text-sm font-medium text-gray-900">Maria Torres</div>
                                    <div class="text-sm text-gray-500">Branch Owner</div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Added Client</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">New client: Sophia Montefalco</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">2025-07-27 04:30 PM</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                    Success
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div>
                                    <div class="text-sm font-medium text-gray-900">Paolo Lin</div>
                                    <div class="text-sm text-gray-500">Operator</div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Login</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">User logged in</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">2025-07-27 08:10 AM</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                    Info
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div>
                                    <div class="text-sm font-medium text-gray-900">Juana Dela Cruz</div>
                                    <div class="text-sm text-gray-500">Branch Owner</div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Updated Therapist</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Modified schedule for Ms. Aya</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">2025-07-26 14:20 PM</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                    Success
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div>
                                    <div class="text-sm font-medium text-gray-900">Rico Mendoza</div>
                                    <div class="text-sm text-gray-500">Operator</div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Created Appointment</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">New booking #A-2306 for John Doe</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">2025-07-26 11:45 AM</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                    Success
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div>
                                    <div class="text-sm font-medium text-gray-900">Maria Torres</div>
                                    <div class="text-sm text-gray-500">Operator</div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Completed Session</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Finished massage for client #A-2301</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">2025-07-26 10:30 AM</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                    Success
                                </span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
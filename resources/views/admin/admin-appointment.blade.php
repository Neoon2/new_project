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

        <!-- Quick Actions -->
        <div class="flex space-x-4 mb-6">
            <a href="appointment" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                Today's Bookings
            </a>
            <a href="appointments.upcoming" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">
                Upcoming Appointments
            </a>
            <a href="recent-actions" class="bg-purple-500 text-white px-4 py-2 rounded hover:bg-purple-600">
                Recent Actions
            </a>
        </div>

        <!-- Appointments Table -->
        <div class="card p-6">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Customer</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Service</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Therapist</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Time</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <img class="h-10 w-10 rounded-full" src="../images/profile/1.jpg" alt="Zoro">
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900">Zoro</div>
                                        <div class="text-sm text-gray-500">A-2301</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">Swedish Massage</div>
                                <div class="text-sm text-gray-500">60 min</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Ms. Aya</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">9:00 AM</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                    Completed
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <a href="#" class="text-indigo-600 hover:text-indigo-900 mr-3">Accept</a>
                                <a href="#" class="text-red-600 hover:text-red-900">Cancel</a>
                            </td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <img class="h-10 w-10 rounded-full" src="../images/profile/2.jpg" alt="Tony Stark">
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900">Tony Stark</div>
                                        <div class="text-sm text-gray-500">A-2302</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">Deep Tissue Massage</div>
                                <div class="text-sm text-gray-500">90 min</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Ms. Snow</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">10:30 AM</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                    In Progress
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <a href="#" class="text-indigo-600 hover:text-indigo-900 mr-3">Accept</a>
                                <a href="#" class="text-red-600 hover:text-red-900">Cancel</a>
                            </td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <img class="h-10 w-10 rounded-full" src="../images/profile/3.jpg" alt="Emily Davis">
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900">Emily Davis</div>
                                        <div class="text-sm text-gray-500">A-2303</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">Hot Stone Therapy</div>
                                <div class="text-sm text-gray-500">75 min</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Ms. Zoey</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">12:00 PM</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                    Upcoming
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <a href="#" class="text-indigo-600 hover:text-indigo-900 mr-3">Accept</a>
                                <a href="#" class="text-red-600 hover:text-red-900">Cancel</a>
                            </td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <img class="h-10 w-10 rounded-full" src="../images/profile/4.jpg" alt="Thomas The Train">
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900">Thomas The Train</div>
                                        <div class="text-sm text-gray-500">A-2304</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">Aromatherapy</div>
                                <div class="text-sm text-gray-500">60 min</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Ms. Bella</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">2:15 PM</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                    Upcoming
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <a href="#" class="text-indigo-600 hover:text-indigo-900 mr-3">Accept</a>
                                <a href="#" class="text-red-600 hover:text-red-900">Cancel</a>
                            </td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <img class="h-10 w-10 rounded-full" src="../images/profile/5.jpg" alt="Olivia Rodrigo">
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900">Olivia Rodrigo</div>
                                        <div class="text-sm text-gray-500">A-2305</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">Thai Massage</div>
                                <div class="text-sm text-gray-500">90 min</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Ms. Kaycee</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">3:30 PM</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                    Upcoming
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <a href="#" class="text-indigo-600 hover:text-indigo-900 mr-3">Accept</a>
                                <a href="#" class="text-red-600 hover:text-red-900">Cancel</a>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
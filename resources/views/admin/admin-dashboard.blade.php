@extends('admin.layouts.app')

@php
    $activeRoute = 'admin.dashboard';
@endphp

@section('content')
    <style>
        .card-header {
            font-weight: 600;
        }

        .card-metric {
            font-size: 1.5rem;
            font-weight: bold;
        }

        .card-sub {
            color: #888;
            font-size: 0.95rem;
        }

        .divider {
            border-bottom: 1px solid #e5e7eb;
            margin: 12px 0;
        }
    </style>

    <!-- Dashboard Content -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Bookings Card -->
        <div class="card p-6">
            <div class="flex items-center justify-between mb-4">
                <span class="card-header text-[#222]">Bookings</span>
                <i class="fas fa-calendar text-2xl text-[#ff6b35]"></i>
            </div>
            <div class="card-metric text-[#222] mb-2">0today</div>
            <div class="card-sub">
                <div>Upcoming (2 hr) 0</div>
                <ul class="mt-2 space-y-1">
                    <li>● Confirmed 0</li>
                    <li>● Pending 0</li>
                    <li>● Cancelled 0</li>
                </ul>
            </div>
        </div>

        <!-- Best Selling Service Card -->
        <div class="card p-6">
            <div class="flex items-center justify-between mb-4">
                <span class="card-header text-[#222]">Best Selling Service</span>
                <i class="fas fa-star text-2xl text-[#ff6b35]"></i>
            </div>
            <div class="mb-3">
                <div class="font-semibold text-[#222]">Combination Massage 90 minutes</div>
                <div class="text-sm text-gray-600">₱500 Per Hour</div>
            </div>
            <div class="card-sub mb-3">→ 0 bookings this week</div>
            <div class="text-sm">
                <div class="font-medium text-gray-700 mb-2">Other popular services:</div>
                <div class="space-y-1">
                    <div class="flex justify-between">
                        <span>Swedish Massage</span>
                        <span>0 bookings</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Hot Stone Therapy</span>
                        <span>0 bookings</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- New Visitors Card -->
        <div class="card p-6">
            <div class="flex items-center justify-between mb-4">
                <span class="card-header text-[#222]">New Visitors</span>
                <i class="fas fa-users text-2xl text-[#ff6b35]"></i>
            </div>
            <div class="card-metric text-[#222] mb-2">today</div>
            <div class="card-sub">
                <div>+12% from yesterday</div>
                <div class="divider"></div>
                <div>Weekly target</div>
                <div>0 visitors</div>
            </div>
        </div>

        <!-- Today's Appointment Quota Card -->
        <div class="card p-6">
            <div class="flex items-center justify-between mb-4">
                <span class="card-header text-[#222]">Today's Appointment Quota</span>
                <i class="fas fa-chart-pie text-2xl text-[#ff6b35]"></i>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b">
                            <th class="text-left py-2">Therapist</th>
                            <th class="text-left py-2">Hrs</th>
                            <th class="text-left py-2">Amount</th>
                            <th class="text-left py-2">Booked</th>
                        </tr>
                    </thead>
                    <tbody class="text-xs">
                        <tr class="border-b">
                            <td class="py-1">Ms. Aya</td>
                            <td class="py-1">0</td>
                            <td class="py-1">0</td>
                            <td class="py-1">0</td>
                        </tr>
                        <tr class="border-b">
                            <td class="py-1">Ms. Snow</td>
                            <td class="py-1">0</td>
                            <td class="py-1">0</td>
                            <td class="py-1">0</td>
                        </tr>
                        <tr class="border-b">
                            <td class="py-1">Mr. Howard</td>
                            <td class="py-1">0</td>
                            <td class="py-1">0</td>
                            <td class="py-1">0</td>
                        </tr>
                        <tr class="border-b">
                            <td class="py-1">Mr. Nathan</td>
                            <td class="py-1">0</td>
                            <td class="py-1">0</td>
                            <td class="py-1">0</td>
                        </tr>
                        <tr class="font-semibold">
                            <td class="py-1">Total:</td>
                            <td class="py-1">0</td>
                            <td class="py-1">0</td>
                            <td class="py-1">0</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Weekly Appointment Quota -->
    <div class="card p-6">
        <div class="flex items-center justify-between mb-4">
            <span class="card-header text-[#222]">Weekly Appointment Quota</span>
            <i class="fas fa-chart-bar text-2xl text-[#ff6b35]"></i>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="text-center">
                <div class="text-2xl font-bold text-green-600">High Demand (≥0%)</div>
            </div>
            <div class="text-center">
                <div class="text-2xl font-bold text-yellow-600">Medium Demand (≥0%)</div>
            </div>
            <div class="text-center">
                <div class="text-2xl font-bold text-red-600">Low Demand (<0%)</div>
            </div>
        </div>
    </div>
@endsection
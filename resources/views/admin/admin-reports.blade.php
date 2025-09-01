@extends('admin.layouts.app')

@php
    $activeRoute = 'admin.reports';
@endphp

@section('content')
    <!-- Reports Content -->
    <div class="space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold text-gray-900 mb-2">Reports & Analytics</h2>
                <p class="text-gray-600">View comprehensive business insights and performance metrics</p>
            </div>
            <div class="flex items-center space-x-4">
                <div class="flex items-center text-sm text-gray-600">
                    <i class="fas fa-calendar mr-2"></i>
                    <span>Last 6 months</span>
                </div>
                <button class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                    <i class="fas fa-download mr-2"></i>Export Report
                </button>
            </div>
        </div>

        <!-- Key Metrics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="card p-6">
                <div class="flex items-center justify-between mb-4">
                    <span class="text-sm font-medium text-gray-600">Total Revenue</span>
                    <i class="fas fa-dollar-sign text-2xl text-green-500"></i>
                </div>
                <div class="text-3xl font-bold text-gray-900 mb-2">₱97,100</div>
                <div class="text-sm text-green-600">+12.5% from last period</div>
            </div>

            <div class="card p-6">
                <div class="flex items-center justify-between mb-4">
                    <span class="text-sm font-medium text-gray-600">Total Appointments</span>
                    <i class="fas fa-calendar-check text-2xl text-blue-500"></i>
                </div>
                <div class="text-3xl font-bold text-gray-900 mb-2">1,305</div>
                <div class="text-sm text-green-600">+8.2% from last period</div>
            </div>

            <div class="card p-6">
                <div class="flex items-center justify-between mb-4">
                    <span class="text-sm font-medium text-gray-600">Average Rating</span>
                    <i class="fas fa-star text-2xl text-yellow-500"></i>
                </div>
                <div class="text-3xl font-bold text-gray-900 mb-2">4.8/5.0</div>
                <div class="text-sm text-green-600">+0.3 from last period</div>
            </div>

            <div class="card p-6">
                <div class="flex items-center justify-between mb-4">
                    <span class="text-sm font-medium text-gray-600">New Clients</span>
                    <i class="fas fa-users text-2xl text-purple-500"></i>
                </div>
                <div class="text-3xl font-bold text-gray-900 mb-2">286</div>
                <div class="text-sm text-green-600">+15.3% from last period</div>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Revenue Overview -->
            <div class="card p-6">
                <h3 class="text-lg font-semibold mb-4">Revenue Overview</h3>
                <div class="h-64 flex items-center justify-center bg-gray-50 rounded-lg">
                    <div class="text-center">
                        <i class="fas fa-chart-line text-4xl text-gray-400 mb-2"></i>
                        <p class="text-gray-500">Revenue Chart</p>
                        <p class="text-sm text-gray-400">Chart visualization would go here</p>
                    </div>
                </div>
            </div>

            <!-- Service Distribution -->
            <div class="card p-6">
                <h3 class="text-lg font-semibold mb-4">Service Distribution</h3>
                <div class="h-64 flex items-center justify-center bg-gray-50 rounded-lg">
                    <div class="text-center">
                        <i class="fas fa-chart-pie text-4xl text-gray-400 mb-2"></i>
                        <p class="text-gray-500">Service Distribution Chart</p>
                        <p class="text-sm text-gray-400">Pie chart visualization would go here</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Detailed Reports -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Monthly Performance -->
            <div class="card p-6">
                <h3 class="text-lg font-semibold mb-4">Monthly Performance</h3>
                <div class="space-y-4">
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-600">January 2025</span>
                        <div class="flex items-center space-x-4">
                            <span class="text-sm font-medium">₱18,500</span>
                            <span class="text-xs text-green-600">+5.2%</span>
                        </div>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-600">December 2024</span>
                        <div class="flex items-center space-x-4">
                            <span class="text-sm font-medium">₱17,200</span>
                            <span class="text-xs text-green-600">+3.8%</span>
                        </div>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-600">November 2024</span>
                        <div class="flex items-center space-x-4">
                            <span class="text-sm font-medium">₱16,800</span>
                            <span class="text-xs text-red-600">-2.1%</span>
                        </div>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-600">October 2024</span>
                        <div class="flex items-center space-x-4">
                            <span class="text-sm font-medium">₱17,100</span>
                            <span class="text-xs text-green-600">+7.3%</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Top Performing Services -->
            <div class="card p-6">
                <h3 class="text-lg font-semibold mb-4">Top Performing Services</h3>
                <div class="space-y-4">
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-600">Combination Massage</span>
                        <div class="flex items-center space-x-4">
                            <span class="text-sm font-medium">156 bookings</span>
                            <span class="text-xs text-green-600">+12%</span>
                        </div>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-600">Deep Tissue Massage</span>
                        <div class="flex items-center space-x-4">
                            <span class="text-sm font-medium">134 bookings</span>
                            <span class="text-xs text-green-600">+8%</span>
                        </div>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-600">Swedish Massage</span>
                        <div class="flex items-center space-x-4">
                            <span class="text-sm font-medium">128 bookings</span>
                            <span class="text-xs text-green-600">+5%</span>
                        </div>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-600">Hot Stone Therapy</span>
                        <div class="flex items-center space-x-4">
                            <span class="text-sm font-medium">98 bookings</span>
                            <span class="text-xs text-red-600">-3%</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Customer Insights -->
        <div class="card p-6">
            <h3 class="text-lg font-semibold mb-4">Customer Insights</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="text-center">
                    <div class="text-2xl font-bold text-gray-900 mb-2">68%</div>
                    <div class="text-sm text-gray-600">Repeat Customers</div>
                </div>
                <div class="text-center">
                    <div class="text-2xl font-bold text-gray-900 mb-2">4.2</div>
                    <div class="text-sm text-gray-600">Average Visits per Customer</div>
                </div>
                <div class="text-center">
                    <div class="text-2xl font-bold text-gray-900 mb-2">₱1,250</div>
                    <div class="text-sm text-gray-600">Average Revenue per Customer</div>
                </div>
            </div>
        </div>
    </div>
@endsection
@extends('admin.layouts.app')

@php
    $activeRoute = 'admin.service';
@endphp

@section('content')
    <!-- Services Content -->
    <div class="space-y-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-900 mb-2">Services</h2>
            <p class="text-gray-600">Manage all massage services offered</p>
        </div>

        <!-- Services Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <!-- Swedish Massage -->
            <div class="card p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold">Swedish Massage</h3>
                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Active</span>
                </div>
                <p class="text-gray-600 mb-4">Relaxing full-body massage</p>
                <div class="space-y-2 mb-4">
                    <div class="flex items-center text-sm">
                        <i class="fas fa-clock mr-2 text-gray-400"></i>
                        <span>60 min</span>
                    </div>
                    <div class="flex items-center text-sm">
                        <i class="fas fa-dollar-sign mr-2 text-gray-400"></i>
                        <span>₱500</span>
                    </div>
                    <div class="flex items-center text-sm">
                        <i class="fas fa-calendar mr-2 text-gray-400"></i>
                        <span>120 bookings</span>
                    </div>
                    <div class="flex items-center text-sm">
                        <i class="fas fa-star mr-2 text-gray-400"></i>
                        <span>4.7 rating</span>
                    </div>
                </div>
                <div class="flex space-x-2">
                    <a href="#" class="text-indigo-600 hover:text-indigo-900 text-sm">Edit</a>
                    <a href="#" class="text-red-600 hover:text-red-900 text-sm">Delete</a>
                </div>
            </div>

            <!-- Deep Tissue Massage -->
            <div class="card p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold">Deep Tissue Massage</h3>
                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Active</span>
                </div>
                <p class="text-gray-600 mb-4">Targets deeper muscle layers</p>
                <div class="space-y-2 mb-4">
                    <div class="flex items-center text-sm">
                        <i class="fas fa-clock mr-2 text-gray-400"></i>
                        <span>60 min</span>
                    </div>
                    <div class="flex items-center text-sm">
                        <i class="fas fa-dollar-sign mr-2 text-gray-400"></i>
                        <span>₱500</span>
                    </div>
                    <div class="flex items-center text-sm">
                        <i class="fas fa-calendar mr-2 text-gray-400"></i>
                        <span>120 bookings</span>
                    </div>
                    <div class="flex items-center text-sm">
                        <i class="fas fa-star mr-2 text-gray-400"></i>
                        <span>4.7 rating</span>
                    </div>
                </div>
                <div class="flex space-x-2">
                    <a href="#" class="text-indigo-600 hover:text-indigo-900 text-sm">Edit</a>
                    <a href="#" class="text-red-600 hover:text-red-900 text-sm">Delete</a>
                </div>
            </div>

            <!-- Hot Stone Therapy -->
            <div class="card p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold">Hot Stone Therapy</h3>
                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Active</span>
                </div>
                <p class="text-gray-600 mb-4">Heated stones for muscle relief</p>
                <div class="space-y-2 mb-4">
                    <div class="flex items-center text-sm">
                        <i class="fas fa-clock mr-2 text-gray-400"></i>
                        <span>60 min</span>
                    </div>
                    <div class="flex items-center text-sm">
                        <i class="fas fa-dollar-sign mr-2 text-gray-400"></i>
                        <span>₱500</span>
                    </div>
                    <div class="flex items-center text-sm">
                        <i class="fas fa-calendar mr-2 text-gray-400"></i>
                        <span>120 bookings</span>
                    </div>
                    <div class="flex items-center text-sm">
                        <i class="fas fa-star mr-2 text-gray-400"></i>
                        <span>4.7 rating</span>
                    </div>
                </div>
                <div class="flex space-x-2">
                    <a href="#" class="text-indigo-600 hover:text-indigo-900 text-sm">Edit</a>
                    <a href="#" class="text-red-600 hover:text-red-900 text-sm">Delete</a>
                </div>
            </div>

            <!-- Aromatherapy -->
            <div class="card p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold">Aromatherapy</h3>
                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">Inactive</span>
                </div>
                <p class="text-gray-600 mb-4">Essential oils for relaxation</p>
                <div class="space-y-2 mb-4">
                    <div class="flex items-center text-sm">
                        <i class="fas fa-clock mr-2 text-gray-400"></i>
                        <span>60 min</span>
                    </div>
                    <div class="flex items-center text-sm">
                        <i class="fas fa-dollar-sign mr-2 text-gray-400"></i>
                        <span>₱500</span>
                    </div>
                    <div class="flex items-center text-sm">
                        <i class="fas fa-calendar mr-2 text-gray-400"></i>
                        <span>120 bookings</span>
                    </div>
                    <div class="flex items-center text-sm">
                        <i class="fas fa-star mr-2 text-gray-400"></i>
                        <span>4.7 rating</span>
                    </div>
                </div>
                <div class="flex space-x-2">
                    <a href="#" class="text-indigo-600 hover:text-indigo-900 text-sm">Edit</a>
                    <a href="#" class="text-red-600 hover:text-red-900 text-sm">Delete</a>
                </div>
            </div>

            <!-- Thai Massage -->
            <div class="card p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold">Thai Massage</h3>
                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Active</span>
                </div>
                <p class="text-gray-600 mb-4">Traditional stretching massage</p>
                <div class="space-y-2 mb-4">
                    <div class="flex items-center text-sm">
                        <i class="fas fa-clock mr-2 text-gray-400"></i>
                        <span>60 min</span>
                    </div>
                    <div class="flex items-center text-sm">
                        <i class="fas fa-dollar-sign mr-2 text-gray-400"></i>
                        <span>₱500</span>
                    </div>
                    <div class="flex items-center text-sm">
                        <i class="fas fa-calendar mr-2 text-gray-400"></i>
                        <span>120 bookings</span>
                    </div>
                    <div class="flex items-center text-sm">
                        <i class="fas fa-star mr-2 text-gray-400"></i>
                        <span>4.7 rating</span>
                    </div>
                </div>
                <div class="flex space-x-2">
                    <a href="#" class="text-indigo-600 hover:text-indigo-900 text-sm">Edit</a>
                    <a href="#" class="text-red-600 hover:text-red-900 text-sm">Delete</a>
                </div>
            </div>

            <!-- Combination Massage -->
            <div class="card p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold">Combination Massage</h3>
                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Active</span>
                </div>
                <p class="text-gray-600 mb-4">A blend of techniques for ultimate relaxation</p>
                <div class="space-y-2 mb-4">
                    <div class="flex items-center text-sm">
                        <i class="fas fa-clock mr-2 text-gray-400"></i>
                        <span>60 min</span>
                    </div>
                    <div class="flex items-center text-sm">
                        <i class="fas fa-dollar-sign mr-2 text-gray-400"></i>
                        <span>₱500</span>
                    </div>
                    <div class="flex items-center text-sm">
                        <i class="fas fa-calendar mr-2 text-gray-400"></i>
                        <span>120 bookings</span>
                    </div>
                    <div class="flex items-center text-sm">
                        <i class="fas fa-star mr-2 text-gray-400"></i>
                        <span>4.7 rating</span>
                    </div>
                </div>
                <div class="flex space-x-2">
                    <a href="#" class="text-indigo-600 hover:text-indigo-900 text-sm">Edit</a>
                    <a href="#" class="text-red-600 hover:text-red-900 text-sm">Delete</a>
                </div>
            </div>
        </div>

        <!-- Service Analytics -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="card p-6">
                <h3 class="text-lg font-semibold mb-4">Revenue by Service Type</h3>
                <div class="space-y-3">
                    <div class="flex justify-between items-center">
                        <span>Combination Massage</span>
                        <span class="font-semibold">₱70,000</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span>Deep Tissue Massage</span>
                        <span class="font-semibold">₱56,000</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span>Thai Massage</span>
                        <span class="font-semibold">₱33,600</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span>Others</span>
                        <span class="font-semibold">₱40,400</span>
                    </div>
                </div>
            </div>

            <div class="card p-6">
                <h3 class="text-lg font-semibold mb-4">Monthly Service Trends</h3>
                <div class="space-y-3">
                    <div class="flex justify-between items-center">
                        <span>Combination</span>
                        <span class="font-semibold">28</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span>Deep Tissue</span>
                        <span class="font-semibold">23</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span>Thai Massage</span>
                        <span class="font-semibold">12</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span>Swedish</span>
                        <span class="font-semibold">19</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span>Aromatherapy</span>
                        <span class="font-semibold">14</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Add-On Services -->
        <div class="card p-6">
            <h3 class="text-lg font-semibold mb-4">Service Management</h3>
            <div class="mb-4">
                <h4 class="font-medium mb-3">Add-On Services</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="flex items-center space-x-3">
                        <input type="checkbox" checked class="rounded">
                        <span>Body Scrub</span>
                        <span class="text-sm text-gray-500">₱150</span>
                    </div>
                    <div class="flex items-center space-x-3">
                        <input type="checkbox" checked class="rounded">
                        <span>Ventosa</span>
                        <span class="text-sm text-gray-500">₱150</span>
                    </div>
                    <div class="flex items-center space-x-3">
                        <input type="checkbox" class="rounded">
                        <span>Ear Candling</span>
                        <span class="text-sm text-gray-500">₱150</span>
                    </div>
                    <div class="flex items-center space-x-3">
                        <input type="checkbox" class="rounded">
                        <span>Foot Reflexology</span>
                        <span class="text-sm text-gray-500">₱150</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
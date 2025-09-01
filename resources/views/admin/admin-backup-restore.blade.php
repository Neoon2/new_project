@extends('admin.layouts.app')

@php
    $activeRoute = 'admin.backup';
@endphp

@section('content')
    <!-- Backup & Restore Content -->
    <div class="space-y-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-900 mb-2">Backup & Restore</h2>
            <p class="text-gray-600">Manage database backups and system restoration</p>
        </div>

        <!-- Backup Section -->
        <div class="card p-6">
            <h3 class="text-lg font-semibold mb-4">Database Backup</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h4 class="font-medium mb-2">Create Backup</h4>
                    <p class="text-sm text-gray-600 mb-4">Create a full database backup</p>
                    <button class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                        <i class="fas fa-download mr-2"></i>Create Backup
                    </button>
                </div>
                <div>
                    <h4 class="font-medium mb-2">Last Backup</h4>
                    <p class="text-sm text-gray-600">2025-01-15 14:30:00</p>
                    <p class="text-xs text-gray-500">Size: 2.4 MB</p>
                </div>
            </div>
        </div>

        <!-- Restore Section -->
        <div class="card p-6">
            <h3 class="text-lg font-semibold mb-4">Database Restore</h3>
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Select Backup File</label>
                    <input type="file" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                </div>
                <button class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">
                    <i class="fas fa-upload mr-2"></i>Restore Database
                </button>
            </div>
        </div>

        <!-- Backup History -->
        <div class="card p-6">
            <h3 class="text-lg font-semibold mb-4">Backup History</h3>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Size</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">2025-01-15 14:30:00</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">2.4 MB</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Full Backup</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Completed</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <a href="#" class="text-indigo-600 hover:text-indigo-900 mr-3">Download</a>
                                <a href="#" class="text-red-600 hover:text-red-900">Delete</a>
                            </td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">2025-01-14 09:15:00</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">2.3 MB</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Full Backup</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Completed</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <a href="#" class="text-indigo-600 hover:text-indigo-900 mr-3">Download</a>
                                <a href="#" class="text-red-600 hover:text-red-900">Delete</a>
                            </td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">2025-01-13 16:45:00</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">2.2 MB</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Incremental Backup</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Completed</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <a href="#" class="text-indigo-600 hover:text-indigo-900 mr-3">Download</a>
                                <a href="#" class="text-red-600 hover:text-red-900">Delete</a>
                            </td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">2025-01-12 11:20:00</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">2.1 MB</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Full Backup</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Failed</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <a href="#" class="text-gray-400 mr-3">Download</a>
                                <a href="#" class="text-red-600 hover:text-red-900">Delete</a>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Backup Settings -->
        <div class="card p-6">
            <h3 class="text-lg font-semibold mb-4">Backup Settings</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h4 class="font-medium mb-3">Automated Backups</h4>
                    <div class="space-y-3">
                        <div class="flex items-center">
                            <input type="checkbox" checked class="rounded mr-3">
                            <span class="text-sm">Enable daily backups</span>
                        </div>
                        <div class="flex items-center">
                            <input type="checkbox" class="rounded mr-3">
                            <span class="text-sm">Enable weekly full backups</span>
                        </div>
                        <div class="flex items-center">
                            <input type="checkbox" class="rounded mr-3">
                            <span class="text-sm">Enable monthly archives</span>
                        </div>
                    </div>
                </div>
                <div>
                    <h4 class="font-medium mb-3">Retention Policy</h4>
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-sm">Daily backups:</span>
                            <span class="text-sm font-medium">7 days</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-sm">Weekly backups:</span>
                            <span class="text-sm font-medium">4 weeks</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-sm">Monthly backups:</span>
                            <span class="text-sm font-medium">12 months</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
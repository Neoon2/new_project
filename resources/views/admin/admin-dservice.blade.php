<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>J4WIN Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'poppins', serif;
            background: #f6fafd;
        }

        .sidebar-link.active {
            background: #ff6b35;
            color: #fff;
            font-family: 'times new roman', serif;
        }

        .sidebar-link {
            transition: background 0.2s, color 0.2s;
        }

        .card {
            background: #eafaf3;
            border-radius: 16px;
            box-shadow: 0 2px 8px #0001;
        }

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
</head>

<body>
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <aside class="w-64 bg-white shadow flex flex-col py-6 px-4">
            <div class="mb-8">
                <span class="text-2xl font-bold text-[#222]">J4WIN Dashboard</span>
            </div>
            <nav class="flex-1">
                <ul class="space-y-2">
                    <li><a href="admin-dashboard" class="sidebar-link flex items-center px-4 py-2 rounded"><i
                                class="fas fa-home mr-2"></i>Dashboard</a></li>
                    <li><a href="admin-appointment" class="sidebar-link flex items-center px-4 py-2 rounded"><i
                                class="fas fa-calendar-check mr-2"></i>Appointments</a></li>
                    <li><a href="admin-dservice" class="sidebar-link active flex items-center px-4 py-2 rounded"><i
                                class="fas fa-concierge-bell mr-2"></i>Services</a></li>
                    <li><a href="admin-therapist" class="sidebar-link flex items-center px-4 py-2 rounded"><i
                                class="fas fa-user-md mr-2"></i>Therapists</a></li>
                    <li><a href="admin-reports" class="sidebar-link flex items-center px-4 py-2 rounded"><i
                                class="fas fa-chart-bar mr-2"></i>Reports</a></li>
                    <li><a href="admin-historylogs" class="sidebar-link flex items-center px-4 py-2 rounded"><i
                                class="fas fa-history mr-2"></i>History Logs</a></li>
                    <li><a href="admin-backup&restore" class="sidebar-link flex items-center px-4 py-2 rounded"><i
                                class="fas fa-database mr-2"></i>Backup & Restore</a></li>
                    <li><a href="homepage" class="sidebar-link flex items-center px-4 py-2 rounded"><i
                                class="fas fa-sign-out-alt mr-2"></i>Logout</a></li>
                </ul>
            </nav>
        </aside>
        <!-- Main Content -->
        <main class="flex-1 px-8 py-6">
            <!-- Header -->
            <div class="flex items-center justify-between mb-6">
                <div>
                    <div class="flex items-center space-x-3">
                        <img src="../images/icon-logo/Group-Logo.png" alt="J4WIN MASSAGE" class="h-8 inline-block mr-2"
                            style="align-items: center;">
                    </div>
                </div>
                <div class="flex items-center space-x-3">
                    <div class="flex items-center bg-[#f3f6fa] px-3 py-2 rounded-full">
                        <div
                            class="bg-[#67a980] text-white rounded-full w-8 h-8 flex items-center justify-center font-bold mr-2">
                            AS</div>
                        <div>
                            <div class="text-sm font-semibold">Admin Staff</div>
                            <div class="text-xs text-gray-500">admin@j4winmassage.com</div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Services Section -->
            <div class="bg-[#eafaf3] rounded-2xl p-6 shadow mb-8">
                <h2 class="text-2xl font-semibold text-[#ff6b35] mb-1">Services</h2>
                <p class="text-gray-500 mb-4 text-sm">Manage all massage services offered</p>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <!-- Swedish Massage Card -->
                    <div class="card p-5 flex flex-col">
                        <div class="card-header text-[#222] text-lg mb-2 font-semibold">Swedish Massage</div>
                        <div class="card-sub mb-2">Relaxing full-body massage</div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="card-metric">₱500</span>
                            <span class="bg-[#67a980] text-white text-xs px-3 py-1 rounded-full">Active</span>
                        </div>
                        <!-- New info row -->
                        <div class="flex flex-col gap-1 mb-3 text-sm text-gray-600">
                            <div class="flex items-center gap-2">
                                <i class="fas fa-clock text-gray-400"></i>
                                <span>60 min</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <i class="fas fa-money-bill-wave text-gray-400"></i>
                                <span>₱500</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <i class="fas fa-users text-gray-400"></i>
                                <span>120 bookings</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <i class="fas fa-star text-yellow-400"></i>
                                <span>4.7 rating</span>
                            </div>
                        </div>
                        <div class="flex space-x-4 mt-auto">
                            <a href="#" class="text-[#67a980] font-semibold hover:underline">Edit</a>
                            <a href="#" class="text-[#ff6b35] font-semibold hover:underline">Delete</a>
                        </div>
                    </div>
                    <!-- Deep Tissue Massage Card -->
                    <div class="card p-5 flex flex-col">
                        <div class="card-header text-[#222] text-lg mb-2 font-semibold">Deep Tissue Massage</div>
                        <div class="card-sub mb-2">Targets deeper muscle layers</div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="card-metric">₱700</span>
                            <span class="bg-[#67a980] text-white text-xs px-3 py-1 rounded-full">Active</span>
                        </div>
                        <!-- New info row -->
                        <div class="flex flex-col gap-1 mb-3 text-sm text-gray-600">
                            <div class="flex items-center gap-2">
                                <i class="fas fa-clock text-gray-400"></i>
                                <span>60 min</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <i class="fas fa-money-bill-wave text-gray-400"></i>
                                <span>₱500</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <i class="fas fa-users text-gray-400"></i>
                                <span>120 bookings</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <i class="fas fa-star text-yellow-400"></i>
                                <span>4.7 rating</span>
                            </div>
                        </div>
                        <div class="flex space-x-4 mt-auto">
                            <a href="#" class="text-[#67a980] font-semibold hover:underline">Edit</a>
                            <a href="#" class="text-[#ff6b35] font-semibold hover:underline">Delete</a>
                        </div>
                    </div>
                    <!-- Hot Stone Therapy Card -->
                    <div class="card p-5 flex flex-col">
                        <div class="card-header text-[#222] text-lg mb-2 font-semibold">Hot Stone Therapy</div>
                        <div class="card-sub mb-2">Heated stones for muscle relief</div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="card-metric">₱800</span>
                            <span class="bg-[#67a980] text-white text-xs px-3 py-1 rounded-full">Active</span>
                        </div>
                        <!-- New info row -->
                        <div class="flex flex-col gap-1 mb-3 text-sm text-gray-600">
                            <div class="flex items-center gap-2">
                                <i class="fas fa-clock text-gray-400"></i>
                                <span>60 min</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <i class="fas fa-money-bill-wave text-gray-400"></i>
                                <span>₱500</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <i class="fas fa-users text-gray-400"></i>
                                <span>120 bookings</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <i class="fas fa-star text-yellow-400"></i>
                                <span>4.7 rating</span>
                            </div>
                        </div>
                        <div class="flex space-x-4 mt-auto">
                            <a href="#" class="text-[#67a980] font-semibold hover:underline">Edit</a>
                            <a href="#" class="text-[#ff6b35] font-semibold hover:underline">Delete</a>
                        </div>
                    </div>
                    <!-- Aromatherapy Card -->
                    <div class="card p-5 flex flex-col">
                        <div class="card-header text-[#222] text-lg mb-2 font-semibold">Aromatherapy</div>
                        <div class="card-sub mb-2">Essential oils for relaxation</div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="card-metric">₱600</span>
                            <span class="bg-[#e5a853] text-white text-xs px-3 py-1 rounded-full">Inactive</span>
                        </div>
                        <!-- New info row -->
                        <div class="flex flex-col gap-1 mb-3 text-sm text-gray-600">
                            <div class="flex items-center gap-2">
                                <i class="fas fa-clock text-gray-400"></i>
                                <span>60 min</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <i class="fas fa-money-bill-wave text-gray-400"></i>
                                <span>₱500</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <i class="fas fa-users text-gray-400"></i>
                                <span>120 bookings</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <i class="fas fa-star text-yellow-400"></i>
                                <span>4.7 rating</span>
                            </div>
                        </div>
                        <div class="flex space-x-4 mt-auto">
                            <a href="#" class="text-[#67a980] font-semibold hover:underline">Edit</a>
                            <a href="#" class="text-[#ff6b35] font-semibold hover:underline">Delete</a>
                        </div>
                    </div>
                    <!-- Thai Massage Card -->
                    <div class="card p-5 flex flex-col">
                        <div class="card-header text-[#222] text-lg mb-2 font-semibold">Thai Massage</div>
                        <div class="card-sub mb-2">Traditional stretching massage</div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="card-metric">₱900</span>
                            <span class="bg-[#67a980] text-white text-xs px-3 py-1 rounded-full">Active</span>
                        </div>
                        <!-- New info row -->
                        <div class="flex flex-col gap-1 mb-3 text-sm text-gray-600">
                            <div class="flex items-center gap-2">
                                <i class="fas fa-clock text-gray-400"></i>
                                <span>60 min</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <i class="fas fa-money-bill-wave text-gray-400"></i>
                                <span>₱500</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <i class="fas fa-users text-gray-400"></i>
                                <span>120 bookings</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <i class="fas fa-star text-yellow-400"></i>
                                <span>4.7 rating</span>
                            </div>
                        </div>
                        <div class="flex space-x-4 mt-auto">
                            <a href="#" class="text-[#67a980] font-semibold hover:underline">Edit</a>
                            <a href="#" class="text-[#ff6b35] font-semibold hover:underline">Delete</a>
                        </div>
                    </div>
                    <!-- Combination Massage Card -->
                    <div class="card p-5 flex flex-col">
                        <div class="card-header text-[#222] text-lg mb-2 font-semibold">Combination Massage</div>
                        <div class="card-sub mb-2">A blend of techniques for ultimate relaxation</div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="card-metric">₱900</span>
                            <span class="bg-[#67a980] text-white text-xs px-3 py-1 rounded-full">Active</span>
                        </div>
                        <!-- New info row -->
                        <div class="flex flex-col gap-1 mb-3 text-sm text-gray-600">
                            <div class="flex items-center gap-2">
                                <i class="fas fa-clock text-gray-400"></i>
                                <span>60 min</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <i class="fas fa-money-bill-wave text-gray-400"></i>
                                <span>₱500</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <i class="fas fa-users text-gray-400"></i>
                                <span>120 bookings</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <i class="fas fa-star text-yellow-400"></i>
                                <span>4.7 rating</span>
                            </div>
                        </div>
                        <div class="flex space-x-4 mt-auto">
                            <a href="#" class="text-[#67a980] font-semibold hover:underline">Edit</a>
                            <a href="#" class="text-[#ff6b35] font-semibold hover:underline">Delete</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Service Analytics Card -->
                <div class="bg-white rounded-2xl p-6 shadow">
                    <h3 class="text-lg font-semibold mb-4 text-[#222]">Service Analytics</h3>
                    <div class="mb-6">
                        <div class="text-sm font-semibold mb-2 text-gray-600">Revenue by Service Type</div>
                        <div class="mb-3">
                            <div class="flex justify-between text-sm mb-1">
                                <span>Combination Massage</span>
                                <span class="font-semibold">₱70,000</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded h-2">
                                <div class="bg-orange-400 h-2 rounded" style="width: 80%;"></div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <div class="flex justify-between text-sm mb-1">
                                <span>Deep Tissue Massage</span>
                                <span class="font-semibold">₱56,000</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded h-2">
                                <div class="bg-orange-400 h-2 rounded" style="width: 65%;"></div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <div class="flex justify-between text-sm mb-1">
                                <span>Thai Massage</span>
                                <span class="font-semibold">₱33,600</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded h-2">
                                <div class="bg-orange-400 h-2 rounded" style="width: 40%;"></div>
                            </div>
                        </div>
                        <div>
                            <div class="flex justify-between text-sm mb-1">
                                <span>Others</span>
                                <span class="font-semibold">₱40,400</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded h-2">
                                <div class="bg-orange-400 h-2 rounded" style="width: 48%;"></div>
                            </div>
                        </div>
                    </div>
                    <div>
                        <div class="text-sm font-semibold mb-2 text-gray-600">Monthly Service Trends</div>
                        <div class="flex space-x-6 text-center">
                            <div>
                                <div class="text-[#222] font-bold text-lg">28</div>
                                <div class="text-xs text-gray-500">Combination</div>
                            </div>
                            <div>
                                <div class="text-[#222] font-bold text-lg">23</div>
                                <div class="text-xs text-gray-500">Deep Tissue</div>
                            </div>
                            <div>
                                <div class="text-[#222] font-bold text-lg">12</div>
                                <div class="text-xs text-gray-500">Thai Massage</div>
                            </div>
                            <div>
                                <div class="text-[#222] font-bold text-lg">19</div>
                                <div class="text-xs text-gray-500">Swedish</div>
                            </div>
                            <div>
                                <div class="text-[#222] font-bold text-lg">14</div>
                                <div class="text-xs text-gray-500">Aromatherapy</div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Service Management Card -->
                <div class="bg-white rounded-2xl p-6 shadow">
                    <h3 class="text-lg font-semibold mb-4 text-[#222]">Service Management</h3>
                    <div class="text-sm font-semibold mb-2 text-gray-600">Add-On Services</div>
                    <form class="space-y-3">
                        <div class="flex items-center justify-between">
                            <label class="flex items-center gap-2">
                                <input type="checkbox" checked class="form-checkbox text-[#67a980] rounded">
                                <span>Body Scrub</span>
                            </label>
                            <span class="text-gray-700 font-semibold">₱150</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <label class="flex items-center gap-2">
                                <input type="checkbox" checked class="form-checkbox text-[#67a980] rounded">
                                <span>Ventosa</span>
                            </label>
                            <span class="text-gray-700 font-semibold">₱150</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <label class="flex items-center gap-2">
                                <input type="checkbox" class="form-checkbox text-[#67a980] rounded">
                                <span>Ear Candling</span>
                            </label>
                            <span class="text-gray-700 font-semibold">₱150</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <label class="flex items-center gap-2">
                                <input type="checkbox" class="form-checkbox text-[#67a980] rounded">
                                <span>Foot Reflexology</span>
                            </label>
                            <span class="text-gray-700 font-semibold">₱150</span>
                        </div>
                    </form>
                </div>
            </div>
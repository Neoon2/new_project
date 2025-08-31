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
                    <li><a href="admin-dservice" class="sidebar-link flex items-center px-4 py-2 rounded"><i
                                class="fas fa-concierge-bell mr-2"></i>Services</a></li>
                    <li><a href="admin-therapist" class="sidebar-link active flex items-center px-4 py-2 rounded"><i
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
            <!-- Therapists Section -->
            <div class="bg-[#eafaf3] rounded-2xl p-6 shadow mb-8">
                <h2 class="text-2xl font-semibold text-[#ff6b35] mb-1">Therapists</h2>
                <div class="flex flex-wrap items-center justify-between mb-4 gap-2">
                    <div class="flex gap-2">
                        <select class="border rounded px-3 py-2 text-sm text-gray-700 bg-white focus:outline-none">
                            <option>All Specialties</option>
                            <option>Swedish</option>
                            <option>Deep Tissue</option>
                            <option>Hot Stone</option>
                            <option>Aromatherapy</option>
                            <option>Combination</option>
                        </select>
                        <select class="border rounded px-3 py-2 text-sm text-gray-700 bg-white focus:outline-none">
                            <option>All Branches</option>
                            <option>Pampanga</option>
                            <option>La Union</option>
                            <option>Baliuag</option>
                            <option>Baguio City</option>
                        </select>
                    </div>
                    <button
                        class="bg-[#ff6b35] text-white px-5 py-2 rounded font-semibold hover:bg-[#e5a853] transition">Add
                        New Therapist</button>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead>
                            <tr class="bg-[#f3f6fa] text-gray-500 text-sm">
                                <th class="py-2 px-4 text-left">Therapist</th>
                                <th class="py-2 px-4 text-left">Specialties</th>
                                <th class="py-2 px-4 text-left">Experience</th>
                                <th class="py-2 px-4 text-left">Branches</th>
                                <th class="py-2 px-4 text-left">Rating</th>
                                <th class="py-2 px-4 text-left">Status</th>
                                <th class="py-2 px-4 text-left">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="bg-white border-b">
                                <td class="py-3 px-4 flex items-center gap-2">
                                    <span
                                        class="bg-[#f3f6fa] text-[#ff6b35] font-bold rounded-full w-9 h-9 flex items-center justify-center mr-2">JD</span>
                                    <div>
                                        <div class="font-semibold text-[#222]">Juana Dela Cruz</div>
                                        <div class="text-xs text-gray-400">Senior Therapist</div>
                                    </div>
                                </td>
                                <td class="py-3 px-4">
                                    <span class="bg-indigo-100 text-indigo-600 text-xs px-2 py-1 rounded-full mr-1">Deep
                                        Tissue</span>
                                    <span class="bg-indigo-100 text-indigo-600 text-xs px-2 py-1 rounded-full mr-1">Hot
                                        Stone</span>
                                    <span
                                        class="bg-indigo-100 text-indigo-600 text-xs px-2 py-1 rounded-full">Aromatherapy</span>
                                </td>
                                <td class="py-3 px-4">6 years</td>
                                <td class="py-3 px-4">Pampanga</td>
                                <td class="py-3 px-4">
                                    <span class="flex items-center gap-1 text-[#e5a853]">
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <span class="text-gray-700 ml-1">5.0</span>
                                    </span>
                                </td>
                                <td class="py-3 px-4">
                                    <span
                                        class="bg-[#67a980] text-white text-xs px-3 py-1 rounded-full">Available</span>
                                </td>
                                <td class="py-3 px-4">
                                    <a href="#" class="text-[#67a980] font-semibold hover:underline">View</a>
                                </td>
                            </tr>
                            <tr class="bg-white border-b">
                                <td class="py-3 px-4 flex items-center gap-2">
                                    <span
                                        class="bg-[#f3f6fa] text-[#ff6b35] font-bold rounded-full w-9 h-9 flex items-center justify-center mr-2">RM</span>
                                    <div>
                                        <div class="font-semibold text-[#222]">Rico Mendoza</div>
                                        <div class="text-xs text-gray-400">Massage Therapist</div>
                                    </div>
                                </td>
                                <td class="py-3 px-4">
                                    <span
                                        class="bg-indigo-100 text-indigo-600 text-xs px-2 py-1 rounded-full mr-1">Swedish</span>
                                    <span class="bg-indigo-100 text-indigo-600 text-xs px-2 py-1 rounded-full mr-1">Deep
                                        Tissue</span>
                                    <span
                                        class="bg-indigo-100 text-indigo-600 text-xs px-2 py-1 rounded-full">Combination</span>
                                </td>
                                <td class="py-3 px-4">5 years</td>
                                <td class="py-3 px-4">La Union</td>
                                <td class="py-3 px-4">
                                    <span class="flex items-center gap-1 text-[#e5a853]">
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="far fa-star"></i>
                                        <span class="text-gray-700 ml-1">4.8</span>
                                    </span>
                                </td>
                                <td class="py-3 px-4">
                                    <span class="bg-[#e5a853] text-white text-xs px-3 py-1 rounded-full">In
                                        Session</span>
                                </td>
                                <td class="py-3 px-4">
                                    <a href="#" class="text-[#67a980] font-semibold hover:underline">View</a>
                                </td>
                            </tr>
                            <tr class="bg-white border-b">
                                <td class="py-3 px-4 flex items-center gap-2">
                                    <span
                                        class="bg-[#f3f6fa] text-[#ff6b35] font-bold rounded-full w-9 h-9 flex items-center justify-center mr-2">MT</span>
                                    <div>
                                        <div class="font-semibold text-[#222]">Maria Torres</div>
                                        <div class="text-xs text-gray-400">Massage Therapist</div>
                                    </div>
                                </td>
                                <td class="py-3 px-4">
                                    <span
                                        class="bg-indigo-100 text-indigo-600 text-xs px-2 py-1 rounded-full mr-1">Swedish</span>
                                    <span
                                        class="bg-indigo-100 text-indigo-600 text-xs px-2 py-1 rounded-full mr-1">Aromatherapy</span>
                                    <span class="bg-indigo-100 text-indigo-600 text-xs px-2 py-1 rounded-full">Hot
                                        Stone</span>
                                </td>
                                <td class="py-3 px-4">3 years</td>
                                <td class="py-3 px-4">Baliuag</td>
                                <td class="py-3 px-4">
                                    <span class="flex items-center gap-1 text-[#e5a853]">
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="far fa-star"></i>
                                        <span class="text-gray-700 ml-1">4.7</span>
                                    </span>
                                </td>
                                <td class="py-3 px-4">
                                    <span
                                        class="bg-[#67a980] text-white text-xs px-3 py-1 rounded-full">Available</span>
                                </td>
                                <td class="py-3 px-4">
                                    <a href="#" class="text-[#67a980] font-semibold hover:underline">View</a>
                                </td>
                            </tr>
                            <tr class="bg-white">
                                <td class="py-3 px-4 flex items-center gap-2">
                                    <span
                                        class="bg-[#f3f6fa] text-[#ff6b35] font-bold rounded-full w-9 h-9 flex items-center justify-center mr-2">PL</span>
                                    <div>
                                        <div class="font-semibold text-[#222]">Paolo Lin</div>
                                        <div class="text-xs text-gray-400">Junior Therapist</div>
                                    </div>
                                </td>
                                <td class="py-3 px-4">
                                    <span
                                        class="bg-indigo-100 text-indigo-600 text-xs px-2 py-1 rounded-full mr-1">Swedish</span>
                                    <span
                                        class="bg-indigo-100 text-indigo-600 text-xs px-2 py-1 rounded-full">Combination</span>
                                </td>
                                <td class="py-3 px-4">1 year</td>
                                <td class="py-3 px-4">Baguio City</td>
                                <td class="py-3 px-4">
                                    <span class="flex items-center gap-1 text-[#e5a853]">
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="far fa-star"></i>
                                        <span class="text-gray-700 ml-1">4.3</span>
                                    </span>
                                </td>
                                <td class="py-3 px-4">
                                    <span class="bg-red-400 text-white text-xs px-3 py-1 rounded-full">Off Duty</span>
                                </td>
                                <td class="py-3 px-4">
                                    <a href="#" class="text-[#67a980] font-semibold hover:underline">View</a>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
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
                    <li><a href="admin-appointment" class="sidebar-link active flex items-center px-4 py-2 rounded"><i
                                class="fas fa-calendar-check mr-2"></i>Appointments</a></li>
                    <li><a href="admin-dservice" class="sidebar-link flex items-center px-4 py-2 rounded"><i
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
            <!-- Appointments Section -->
            <div class="bg-[#eafaf3] rounded-2xl p-6 shadow mb-8">
                <h2 class="text-2xl font-semibold text-[#ff6b35] mb-1">Appointments</h2>
                <p class="text-gray-500 mb-4 text-sm">Manage all massage appointments</p>
                <!-- Tabs -->
                <div class="flex border-b mb-4">
                    <a href="appointment" class="px-4 py-2 text-[#222] font-semibold border-b-2 border-[#67a980] focus:outline-none">Today's Bookings</a>
                    <a href="appointments.upcoming" class="px-4 py-2 text-gray-500 font-semibold hover:text-[#222] focus:outline-none">Upcoming Appointments</a>
                    <a href="recent-actions" class="px-4 py-2 text-gray-500 font-semibold hover:text-[#222] focus:outline-none">Recent Actions</a>
                </div>
                <!-- Table -->
                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead>
                            <tr class="bg-[#f3f6fa] text-gray-500 text-sm">
                                <th class="py-2 px-4 text-left">Customer</th>
                                <th class="py-2 px-4 text-left">Service</th>
                                <th class="py-2 px-4 text-left">Therapist</th>
                                <th class="py-2 px-4 text-left">Time</th>
                                <th class="py-2 px-4 text-left">Status</th>
                                <th class="py-2 px-4 text-left">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="bg-white border-b">
                                <td class="py-3 px-4 flex items-center gap-2">
                                    <img src="https://ui-avatars.com/api/?name=Zoro" class="w-8 h-8 rounded-full" alt="Zoro">
                                    <div>
                                        <div class="font-semibold text-[#222]">Zoro</div>
                                        <div class="text-xs text-gray-400">A-2301</div>
                                    </div>
                                </td>
                                <td class="py-3 px-4">
                                    <div>Swedish Massage</div>
                                    <div class="text-xs text-gray-400">60 min</div>
                                </td>
                                <td class="py-3 px-4">Ms. Aya</td>
                                <td class="py-3 px-4">9:00 AM</td>
                                <td class="py-3 px-4">
                                    <span class="bg-[#67a980] text-white text-xs px-3 py-1 rounded-full">Completed</span>
                                </td>
                                <td class="py-3 px-4">
                                    <a href="#" class="text-[#67a980] font-semibold mr-4 hover:underline">Accept</a>
                                    <a href="#" class="text-[#ff6b35] font-semibold hover:underline">Cancel</a>
                                </td>
                            </tr>
                            <tr class="bg-white border-b">
                                <td class="py-3 px-4 flex items-center gap-2">
                                    <img src="https://ui-avatars.com/api/?name=Tony+Stark" class="w-8 h-8 rounded-full" alt="Tony Stark">
                                    <div>
                                        <div class="font-semibold text-[#222]">Tony Stark</div>
                                        <div class="text-xs text-gray-400">A-2302</div>
                                    </div>
                                </td>
                                <td class="py-3 px-4">
                                    <div>Deep Tissue Massage</div>
                                    <div class="text-xs text-gray-400">90 min</div>
                                </td>
                                <td class="py-3 px-4">Ms. Snow</td>
                                <td class="py-3 px-4">10:30 AM</td>
                                <td class="py-3 px-4">
                                    <span class="bg-[#e5a853] text-white text-xs px-3 py-1 rounded-full">In Progress</span>
                                </td>
                                <td class="py-3 px-4">
                                    <a href="#" class="text-[#67a980] font-semibold mr-4 hover:underline">Accept</a>
                                    <a href="#" class="text-[#ff6b35] font-semibold hover:underline">Cancel</a>
                                </td>
                            </tr>
                            <tr class="bg-white border-b">
                                <td class="py-3 px-4 flex items-center gap-2">
                                    <img src="https://ui-avatars.com/api/?name=Emily+Davis" class="w-8 h-8 rounded-full" alt="Emily Davis">
                                    <div>
                                        <div class="font-semibold text-[#222]">Emily Davis</div>
                                        <div class="text-xs text-gray-400">A-2303</div>
                                    </div>
                                </td>
                                <td class="py-3 px-4">
                                    <div>Hot Stone Therapy</div>
                                    <div class="text-xs text-gray-400">75 min</div>
                                </td>
                                <td class="py-3 px-4">Ms. Zoey</td>
                                <td class="py-3 px-4">12:00 PM</td>
                                <td class="py-3 px-4">
                                    <span class="bg-[#67a980] bg-opacity-80 text-white text-xs px-3 py-1 rounded-full">Upcoming</span>
                                </td>
                                <td class="py-3 px-4">
                                    <a href="#" class="text-[#67a980] font-semibold mr-4 hover:underline">Accept</a>
                                    <a href="#" class="text-[#ff6b35] font-semibold hover:underline">Cancel</a>
                                </td>
                            </tr>
                            <tr class="bg-white border-b">
                                <td class="py-3 px-4 flex items-center gap-2">
                                    <img src="https://ui-avatars.com/api/?name=Thomas+The+Traim" class="w-8 h-8 rounded-full" alt="Thomas The Traim">
                                    <div>
                                        <div class="font-semibold text-[#222]">Thomas The Traim</div>
                                        <div class="text-xs text-gray-400">A-2304</div>
                                    </div>
                                </td>
                                <td class="py-3 px-4">
                                    <div>Aromatherapy</div>
                                    <div class="text-xs text-gray-400">60 min</div>
                                </td>
                                <td class="py-3 px-4">Ms. Bella</td>
                                <td class="py-3 px-4">2:15 PM</td>
                                <td class="py-3 px-4">
                                    <span class="bg-[#67a980] bg-opacity-80 text-white text-xs px-3 py-1 rounded-full">Upcoming</span>
                                </td>
                                <td class="py-3 px-4">
                                    <a href="#" class="text-[#67a980] font-semibold mr-4 hover:underline">Accept</a>
                                    <a href="#" class="text-[#ff6b35] font-semibold hover:underline">Cancel</a>
                                </td>
                            </tr>
                            <tr class="bg-white">
                                <td class="py-3 px-4 flex items-center gap-2">
                                    <img src="https://ui-avatars.com/api/?name=Olivia+Rodrigo" class="w-8 h-8 rounded-full" alt="Olivia Rodrigo">
                                    <div>
                                        <div class="font-semibold text-[#222]">Olivia Rodrigo</div>
                                        <div class="text-xs text-gray-400">A-2305</div>
                                    </div>
                                </td>
                                <td class="py-3 px-4">
                                    <div>Thai Massage</div>
                                    <div class="text-xs text-gray-400">90 min</div>
                                </td>
                                <td class="py-3 px-4">Ms. Kaycee</td>
                                <td class="py-3 px-4">3:30 PM</td>
                                <td class="py-3 px-4">
                                    <span class="bg-[#67a980] bg-opacity-80 text-white text-xs px-3 py-1 rounded-full">Upcoming</span>
                                </td>
                                <td class="py-3 px-4">
                                    <a href="#" class="text-[#67a980] font-semibold mr-4 hover:underline">Accept</a>
                                    <a href="#" class="text-[#ff6b35] font-semibold hover:underline">Cancel</a>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</body>

</html>
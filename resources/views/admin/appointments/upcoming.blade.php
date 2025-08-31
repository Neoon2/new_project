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
                    <li><a href="dashboard.html" class="sidebar-link active flex items-center px-4 py-2 rounded"><i
                                class="fas fa-home mr-2"></i>Dashboard</a></li>
                    <li><a href="appointment.html" class="sidebar-link flex items-center px-4 py-2 rounded"><i
                                class="fas fa-calendar-check mr-2"></i>Appointments</a></li>
                    <li><a href="services.html" class="sidebar-link flex items-center px-4 py-2 rounded"><i
                                class="fas fa-concierge-bell mr-2"></i>Services</a></li>
                    <li><a href="therapist.html" class="sidebar-link flex items-center px-4 py-2 rounded"><i
                                class="fas fa-user-md mr-2"></i>Therapists</a></li>
                    <li><a href="reports.html" class="sidebar-link flex items-center px-4 py-2 rounded"><i
                                class="fas fa-chart-bar mr-2"></i>Reports</a></li>
                    <li><a href="historyLogs.html" class="sidebar-link flex items-center px-4 py-2 rounded"><i
                                class="fas fa-history mr-2"></i>History Logs</a></li>
                    <li><a href="backup&restore.html" class="sidebar-link flex items-center px-4 py-2 rounded"><i
                                class="fas fa-database mr-2"></i>Backup & Restore</a></li>
                    <li><a href="Homepage" class="sidebar-link flex items-center px-4 py-2 rounded"><i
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
                        <img src="../images/icon-logo/Group-Logo.png" alt="J4WIN MASSAGE" class="logo-img inline-block mr-2">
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
                    <a href="appointment" class="px-4 py-2 text-gray-500 font-semibold hover:text-[#222] focus:outline-none">Today's Bookings</a>
                    <a href="../upcoming" class="px-4 py-2 text-[#222] font-semibold border-b-2 border-[#67a980] focus:outline-none">Upcoming Appointments</a>
                    <a href="../recent-action" class="px-4 py-2 text-gray-500 font-semibold hover:text-[#222] focus:outline-none">Recent Actions</a>
                </div>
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
                    </table>
                </div>
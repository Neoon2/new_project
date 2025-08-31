<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>J4WIN Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="icon" type="image/x-icon" href="../images/icon-logo/favicon.ico">
    <style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
</style>
    <style>
        body {
            font-family: 'Inter', Arial, Helvetica, sans-serif;
            background: #f6fafd;
        }

        .sidebar-link.active {
            background: #ff6b35;
            color: #fff;
            font-family: 'Inter', Arial, Helvetica, sans-serif;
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
                    <li><a href="admin-dashboard" class="sidebar-link active flex items-center px-4 py-2 rounded"><i
                                class="fas fa-home mr-2"></i>Dashboard</a></li>
                    <li><a href="admin-appointment" class="sidebar-link flex items-center px-4 py-2 rounded"><i
                                class="fas fa-calendar-check mr-2"></i>Appointments</a></li>
                    <li><a href="admin-dservice" class="sidebar-link flex items-center px-4 py-2 rounded"><i
                                class="fas fa-concierge-bell mr-2"></i>Services</a></li>
                    <li><a href="admin-therapist" class="sidebar-link flex items-center px-4 py-2 rounded"><i
                                class="fas fa-user-md mr-2"></i>Therapists</a></li>
                    <li><a href="admin-reports" class="sidebar-link flex items-center px-4 py-2 rounded"><i
                                class="fas fa-chart-bar mr-2"></i>Reports</a></li>
                    <li><a href="admin-historylogs" class="sidebar-link flex items-center px-4 py-2 rounded"><i
                                class="fas fa-history mr-2"></i>History Logs</a></li>
                    <li><a href="/" class="sidebar-link flex items-center px-4 py-2 rounded"><i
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
            <!-- Cards Row 1 -->
            <div class="grid grid-cols-3 gap-6 mb-6">
                <!-- Bookings Card -->
                <div class="card p-6">
                    <div class="flex items-center justify-between">
                        <span class="card-header text-[#222]">Bookings</span>
                        <i class="fas fa-calendar-alt text-purple-400"></i>
                    </div>
                    <div class="card-metric mt-2">0<span class="text-base font-normal text-gray-500">today</span>
                    </div>
                    <div class="divider"></div>
                    <div class="text-sm">
                        <span class="font-semibold">Upcoming (2 hr)</span>
                        <span class="ml-2">0</span>
                        <ul class="mt-2 ml-2 space-y-1">
                            <li><span class="text-green-600">●</span> Confirmed <span class="ml-2">0</span></li>
                            <li><span class="text-yellow-500">●</span> Pending <span class="ml-2">0</span></li>
                            <li><span class="text-red-500">●</span> Cancelled <span class="ml-2">0</span></li>
                        </ul>
                    </div>
                </div>
                <!-- Best Selling Service Card -->
                <div class="card p-6">
                    <div class="flex items-center justify-between">
                        <span class="card-header text-[#222]">Best Selling Service</span>
                        <i class="fas fa-star text-yellow-400"></i>
                    </div>
                    <div class="mt-2">
                        <span class="font-bold text-[#ff6b35]">Combination Massage</span>
                        <span class="text-xs text-gray-500 ml-2">90 minutes</span>
                        <span class="text-xs text-gray-500 ml-2"><br>₱500 Per Hour</span>
                    </div>
                    <div class="card-metric mt-2 text-[#67a980]">&rarr; 0 bookings <span
                            class="text-base font-normal text-gray-500">this week</span></div>
                    <div class="divider"></div>
                    <div class="text-sm">
                        <span class="card-sub">Other popular services:</span>
                        <div class="flex justify-between mt-2">
                            <span>Swedish Massage</span>
                            <span class="font-semibold text-gray-700">0 bookings</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Hot Stone Therapy</span>
                            <span class="font-semibold text-gray-700">0 bookings</span>
                        </div>
                    </div>
                </div>
                <!-- New Visitors Card -->
                <div class="card p-6">
                    <div class="flex items-center justify-between">
                        <span class="card-header text-[#222]">New Visitors</span>
                        <i class="fas fa-user-plus text-blue-400"></i>
                    </div>
                    <div class="card-metric mt-2"><span class="text-base font-normal text-gray-500">today</span>
                    </div>
                    <div class="divider"></div>
                    <div class="text-sm">
                        <span class="text-green-600 font-semibold">+12%</span> <span class="text-gray-500">from
                            yesterday</span>
                        <div class="mt-2">
                            <span class="text-xs text-gray-500">Weekly target</span>
                            <div class="w-full bg-gray-200 rounded h-2 mt-1">
                                <div class="bg-orange-400 h-2 rounded" style="width: 60%;"></div>
                            </div>
                            <span class="text-xs text-gray-500">0 visitors</span>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Cards Row 2 -->
            <div class="grid grid-cols-2 gap-6">
                <!-- Today's Appointment Quota -->
                <div class="card p-6">
                    <div class="flex items-center justify-between">
                        <span class="card-header text-[#222]">Today's Appointment Quota</span>
                        <i class="fas fa-clipboard-list text-green-400"></i>
                    </div>
                    <div class="divider"></div>
                    <table class="w-full text-sm mt-2">
                        <thead>
                            <tr class="text-gray-500">
                                <th class="py-1 text-left">Therapist</th>
                                <th class="py-1 text-right">Hrs</th>
                                <th class="py-1 text-right">Amount</th>
                                <th class="py-1 text-right">Booked</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Ms. Aya</td>
                                <td class="text-right">0</td>
                                <td class="text-right">0</td>
                                <td class="text-right">0</td>
                            </tr>
                            <tr>
                                <td>Ms. Snow</td>
                                <td class="text-right">0</td>
                                <td class="text-right">0</td>
                                <td class="text-right">0</td>
                            </tr>
                            <tr>
                                <td>Mr. Howard</td>
                                <td class="text-right">0</td>
                                <td class="text-right">0</td>
                                <td class="text-right">0</td>
                            </tr>
                            <tr>
                                <td>Mr. Nathan</td>
                                <td class="text-right">0</td>
                                <td class="text-right">0</td>
                                <td class="text-right">0</td>
                            </tr>
                        </tbody>
                        <tfoot>
                            <tr class="font-bold text-gray-700">
                                <td>Total:</td>
                                <td class="text-right">0</td>
                                <td class="text-right">0</td>
                                <td class="text-right">0</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                <!-- Weekly Appointment Quota -->
                <div class="card p-6">
                    <div class="flex items-center justify-between">
                        <span class="card-header text-[#222]">Weekly Appointment Quota</span>
                        <i class="fas fa-chart-bar text-orange-400"></i>
                    </div>
                    <div class="divider"></div>
                    <!-- Simple Bar Chart -->
                    <div class="mt-4">
                        <canvas id="weeklyChart" height="120"></canvas>
                        <div class="flex justify-between mt-2 text-xs text-gray-500">
                            <span class="text-red-500">High Demand (&ge;0%)</span>
                            <span class="text-yellow-500">Medium Demand (&ge;0%)</span>
                            <span class="text-green-500">Low Demand (&lt;0%)</span>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Weekly Appointment Quota Chart
        const ctx = document.getElementById('weeklyChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
                datasets: [{
                    label: 'Appointments',
                    data: [0, 0, 0, 0, 0, 0, 0],
                    backgroundColor: [
                        '#ff6b35', '#ff6b35', '#e5a853', '#ff6b35', '#e5a853', '#67a980', '#67a980'
                    ],
                    borderRadius: 6
                }]
            },
            options: {
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, max: 100, ticks: { stepSize: 20 } }
                }
            }
        });
    </script>
</body>

</html>
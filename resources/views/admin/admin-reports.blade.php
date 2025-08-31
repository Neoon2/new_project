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
                    <li><a href="admin-dashboard" class="sidebar-link  flex items-center px-4 py-2 rounded"><i
                                class="fas fa-home mr-2"></i>Dashboard</a></li>
                    <li><a href="admin-appointment" class="sidebar-link flex items-center px-4 py-2 rounded"><i
                                class="fas fa-calendar-check mr-2"></i>Appointments</a></li>
                    <li><a href="admin-dservice" class="sidebar-link flex items-center px-4 py-2 rounded"><i
                                class="fas fa-concierge-bell mr-2"></i>Services</a></li>
                    <li><a href="admin-therapist" class="sidebar-link flex items-center px-4 py-2 rounded"><i
                                class="fas fa-user-md mr-2"></i>Therapists</a></li>
                    <li><a href="admin-reports" class="sidebar-link active flex items-center px-4 py-2 rounded"><i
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
            <!-- Reports & Analytics Hero Section -->
            <div class="bg-[#eafaf3] rounded-2xl p-6 shadow mb-8">
                <div class="flex flex-wrap items-center justify-between mb-6 gap-2">
                    <h2 class="text-2xl font-semibold text-[#ff6b35]">Reports & Analytics</h2>
                    <div class="flex items-center gap-3">
                        <span class="flex items-center text-gray-500 text-sm"><i
                                class="fas fa-calendar-alt mr-2"></i>Last 6 months</span>
                        <button
                            class="bg-[#ff6b35] text-white px-5 py-2 rounded font-semibold hover:bg-[#e5a853] transition flex items-center gap-2">
                            <i class="fas fa-download"></i> Export Report
                        </button>
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                    <!-- Revenue Overview Chart -->
                    <div>
                        <div class="font-semibold text-gray-700 mb-2">Revenue Overview</div>
                        <canvas id="revenueChart" height="180"></canvas>
                    </div>
                    <!-- Service Distribution Chart -->
                    <div>
                        <div class="font-semibold text-gray-700 mb-2">Service Distribution</div>
                        <canvas id="serviceChart" height="180"></canvas>
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                    <div class="bg-white rounded-xl p-5 shadow flex flex-col items-start">
                        <div class="text-xs text-gray-500 mb-1">Total Revenue</div>
                        <div class="text-2xl font-bold text-[#222] mb-1">₱97,100</div>
                        <div class="text-xs text-green-600 font-semibold">+12.5% from last period</div>
                    </div>
                    <div class="bg-white rounded-xl p-5 shadow flex flex-col items-start">
                        <div class="text-xs text-gray-500 mb-1">Total Appointments</div>
                        <div class="text-2xl font-bold text-[#222] mb-1">1,305</div>
                        <div class="text-xs text-green-600 font-semibold">+8.2% from last period</div>
                    </div>
                    <div class="bg-white rounded-xl p-5 shadow flex flex-col items-start">
                        <div class="text-xs text-gray-500 mb-1">Average Rating</div>
                        <div class="text-2xl font-bold text-[#222] mb-1">4.8/5.0</div>
                        <div class="text-xs text-green-600 font-semibold">+0.3 from last period</div>
                    </div>
                    <div class="bg-white rounded-xl p-5 shadow flex flex-col items-start">
                        <div class="text-xs text-gray-500 mb-1">New Clients</div>
                        <div class="text-2xl font-bold text-[#222] mb-1">286</div>
                        <div class="text-xs text-green-600 font-semibold">+15.3% from last period</div>
                    </div>
                </div>
            </div>
            <!-- Chart.js CDN -->
            <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
            <script>
                // Revenue Overview Line Chart
                const revenueCtx = document.getElementById('revenueChart').getContext('2d');
                new Chart(revenueCtx, {
                    type: 'line',
                    data: {
                        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                        datasets: [{
                            label: 'Revenue',
                            data: [12000, 13500, 15000, 16000, 17500, 19700],
                            borderColor: '#4f46e5',
                            backgroundColor: 'rgba(79,70,229,0.08)',
                            pointBackgroundColor: '#ff6b35',
                            pointBorderColor: '#ff6b35',
                            tension: 0.3,
                            fill: false
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: { legend: { display: false } },
                        scales: {
                            y: { beginAtZero: true }
                        }
                    }
                });

                // Service Distribution Bar Chart
                const serviceCtx = document.getElementById('serviceChart').getContext('2d');
                new Chart(serviceCtx, {
                    type: 'bar',
                    data: {
                        labels: ['Swedish', 'Deep Tissue', 'Hot Stone', 'Other'],
                        datasets: [{
                            label: 'Service Count',
                            data: [36, 27, 20, 7],
                            backgroundColor: [
                                '#ff6b35', '#ff6b35', '#e5e7eb', '#ff6b35'
                            ],
                            borderColor: [
                                '#ff6b35', '#ff6b35', '#4f46e5', '#ff6b35'
                            ],
                            borderWidth: [0, 0, 3, 0],
                            borderSkipped: false
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                callbacks: {
                                    label: function (context) {
                                        if (context.label === 'Hot Stone') {
                                            return 'Hot Stone\nvalue : 20';
                                        }
                                        return context.dataset.label + ' : ' + context.parsed.y;
                                    }
                                }
                            }
                        },
                        scales: {
                            y: { beginAtZero: true }
                        }
                    }
                });
            </script>
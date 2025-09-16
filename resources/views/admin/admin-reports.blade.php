@extends('admin.layouts.app')

@php
    $activeRoute = 'admin.reports';
@endphp

@section('content')
    <!-- Reports Content with Enhanced Scrollable Effects -->
    <div class="space-y-4 overflow-y-auto scrollable-container" style="max-height: 85vh; padding-bottom: 2rem;">
        <div class="flex items-center justify-between sticky top-0 bg-white z-10 pb-3 border-b border-gray-200 mb-4">
            <div>
                <h2 class="text-xl font-bold text-gray-900 mb-1">Reports & Analytics</h2>
                <p class="text-sm text-gray-600">View comprehensive business insights and performance metrics</p>
            </div>
            <button class="bg-blue-500 text-white px-3 py-2 text-sm rounded hover:bg-blue-600 transition-all duration-200 hover:shadow-lg">
                <i class="fas fa-download mr-2"></i>Export Report
            </button>
        </div>

        <!-- Key Metrics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <div class="card p-4">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-sm font-medium text-gray-600">Total Revenue</span>
                    <i class="fas fa-dollar-sign text-xl text-green-500"></i>
                </div>
                <div class="text-2xl font-bold text-gray-900 mb-1" id="totalRevenueDisplay">₱{{ number_format($totalRevenue, 2) }}</div>
                <div class="text-xs text-green-600" id="revenueGrowth">+12.5% from last period</div>
            </div>

            <div class="card p-4">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-sm font-medium text-gray-600">Total Appointments</span>
                    <i class="fas fa-calendar-check text-xl text-blue-500"></i>
                </div>
                <div class="text-2xl font-bold text-gray-900 mb-1" id="totalAppointmentsDisplay">{{ $totalAppointments }}</div>
                <div class="text-xs text-green-600" id="appointmentsGrowth">+8.2% from last period</div>
            </div>

            <div class="card p-4">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-sm font-medium text-gray-600">New Clients</span>
                    <i class="fas fa-users text-xl text-purple-500"></i>
                </div>
                <div class="text-2xl font-bold text-gray-900 mb-1" id="newClientsDisplay">{{ $newClients }}</div>
                <div class="text-xs text-green-600" id="clientsGrowth">+15.3% from last period</div>
            </div>
        </div>
        <!-- Line Chart Analytics -->
        <div class="card p-4">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-base font-semibold">Revenue Trend</h3>
                <div class="flex items-center space-x-3">
                    <select id="chartPeriod" class="text-xs border border-gray-300 rounded px-2 py-1 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="7">Last 7 days</option>
                        <option value="30" selected>Last 30 days</option>
                        <option value="90">Last 3 months</option>
                        <option value="180">Last 6 months</option>
                        <option value="365">Last year</option>
                    </select>
                    <button id="refreshChart" class="text-blue-500 hover:text-blue-700 text-sm">
                        <i class="fas fa-sync-alt"></i>
                    </button>
                </div>
            </div>
            
            <!-- Chart Container -->
            <div class="relative" style="height: 280px;">
                <canvas id="revenueChart" width="800" height="280"></canvas>
                <div id="chartLoading" class="absolute inset-0 flex items-center justify-center bg-white bg-opacity-75 hidden">
                    <div class="flex items-center space-x-2">
                        <div class="animate-spin rounded-full h-5 w-5 border-b-2 border-blue-500"></div>
                        <span class="text-sm text-gray-600">Loading chart data...</span>
                    </div>
                </div>
            </div>
            
            <!-- Chart Legend -->
            <div class="mt-3 flex items-center justify-center space-x-4">
                <div class="flex items-center space-x-2">
                    <div class="w-3 h-3 bg-blue-500 rounded"></div>
                    <span class="text-xs text-gray-600">Revenue</span>
                </div>
            </div>
        </div>

        <!-- Most Popular Services Bar Chart -->
        <div class="card p-4">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-base font-semibold">Most Popular Services</h3>
                <div class="flex items-center space-x-3">
                    <select id="servicesPeriod" class="text-xs border border-gray-300 rounded px-2 py-1 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="7">Last 7 days</option>
                        <option value="30" selected>Last 30 days</option>
                        <option value="90">Last 3 months</option>
                        <option value="180">Last 6 months</option>
                        <option value="365">Last year</option>
                    </select>
                </div>
            </div>
            
            <!-- Services Chart Container -->
            <div style="height: 250px;">
                <canvas id="servicesChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <script>
        // Chart configuration and data
        let revenueChart;
        let servicesChart;
        const chartData = {
            labels: [],
            datasets: [{
                label: 'Revenue (₱)',
                data: [],
                borderColor: 'rgb(59, 130, 246)',
                borderWidth: 2,
                fill: false,
                pointRadius: 3
            }]
        };

        const servicesChartData = {
            labels: [],
            datasets: [{
                data: [],
                backgroundColor: function(context) {
                    const chart = context.chart;
                    const {ctx, chartArea} = chart;
                    
                    if (!chartArea) {
                        return null;
                    }
                    
                    const gradient = ctx.createLinearGradient(0, 0, chartArea.right, 0);
                    gradient.addColorStop(0, 'rgba(255, 165, 0, 1)');    // Full opacity orange
                    gradient.addColorStop(0.5, 'rgba(255, 165, 0, 0.7)'); // 70% opacity
                    gradient.addColorStop(1, 'rgba(255, 165, 0, 0.4)');   // 40% opacity
                    
                    return gradient;
                },
                borderWidth: 0
            }]
        };

        // Initialize charts
        function initChart() {
            const ctx = document.getElementById('revenueChart').getContext('2d');
            revenueChart = new Chart(ctx, {
                type: 'line',
                data: chartData,
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) {
                                    return '₱' + value.toLocaleString();
                                }
                            }
                        }
                    }
                }
            });
        }

        function initServicesChart() {
            const ctx = document.getElementById('servicesChart').getContext('2d');
            servicesChart = new Chart(ctx, {
                type: 'bar',
                data: servicesChartData,
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    indexAxis: 'y',
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        x: {
                            title: {
                                display: true,
                                text: 'Bookings'
                            },
                            ticks: {
                                stepSize: 1,
                                callback: function(value) {
                                    return Number.isInteger(value) ? value : '';
                                }
                            }
                        }
                    }
                }
            });
        }

        // Fetch chart data from server
        async function fetchChartData(period = 30) {
            try {
                showLoading(true);
                const response = await fetch(`/admin/reports/chart-data?period=${period}`, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });
                
                if (!response.ok) {
                    throw new Error('Failed to fetch data');
                }
                
                const data = await response.json();
                updateChart(data);
                updateMetrics(data.metrics);
                
            } catch (error) {
                console.error('Error fetching chart data:', error);
                // Use fallback data if API fails
                useFallbackData(period);
            } finally {
                showLoading(false);
            }
        }


        // Update chart with new data
        function updateChart(data) {
            if (data.labels && data.revenue) {
                chartData.labels = data.labels;
                chartData.datasets[0].data = data.revenue;
                
                if (revenueChart) {
                    revenueChart.update();
                }
            }
        }


        // Update metrics cards
        function updateMetrics(metrics) {
            if (metrics) {
                document.getElementById('totalRevenueDisplay').textContent = '₱' + metrics.totalRevenue.toLocaleString();
                document.getElementById('totalAppointmentsDisplay').textContent = metrics.totalAppointments;
                document.getElementById('newClientsDisplay').textContent = metrics.newClients;
                
                // Update growth indicators
                document.getElementById('revenueGrowth').textContent = metrics.revenueGrowth;
                document.getElementById('appointmentsGrowth').textContent = metrics.appointmentsGrowth;
                document.getElementById('clientsGrowth').textContent = metrics.clientsGrowth;
            }
        }

        // Show/hide loading indicator
        function showLoading(show) {
            const loading = document.getElementById('chartLoading');
            if (show) {
                loading.classList.remove('hidden');
            } else {
                loading.classList.add('hidden');
            }
        }


        // Fallback data for when API is not available
        function useFallbackData(period) {
            let labels, revenue, appointments;
            
            if (period <= 7) {
                labels = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
                revenue = [2500, 3200, 2800, 3500, 4200, 5100, 3800];
            } else if (period <= 30) {
                labels = ['Week 1', 'Week 2', 'Week 3', 'Week 4'];
                revenue = [12500, 15200, 13800, 16500];
            } else if (period <= 90) {
                labels = ['Month 1', 'Month 2', 'Month 3'];
                revenue = [45000, 52000, 48000];
            } else {
                labels = ['Q1', 'Q2', 'Q3', 'Q4'];
                revenue = [135000, 152000, 148000, 165000];
            }
            
            updateChart({ labels, revenue });
        }


        // Fetch and update services chart
        async function fetchServicesData(period) {
            try {
                console.log('Fetching services data for period:', period);
                const response = await fetch(`/admin/api/popular-services?days=${period}`, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });
                
                console.log('Response status:', response.status);
                
                if (!response.ok) {
                    throw new Error(`Failed to fetch services data: ${response.status}`);
                }
                
                const result = await response.json();
                console.log('API Response:', result);
                
                if (result.success && result.data) {
                    // Filter out services with 0 bookings for cleaner display
                    const filteredData = result.data.filter(service => service.bookings > 0);
                    
                    const data = {
                        labels: filteredData.map(service => service.name),
                        data: filteredData.map(service => service.bookings)
                    };
                    
                    console.log('Chart data:', data);
                    updateServicesChart(data);
                } else {
                    console.warn('No data or invalid response format');
                    // Show empty chart if no data
                    updateServicesChart({ labels: [], data: [] });
                }
                
            } catch (error) {
                console.error('Error fetching services data:', error);
                // Use fallback data if API fails
                const fallbackData = {
                    labels: ['Swedish Massage', 'Thai Massage', 'Combination Massage'],
                    data: [10, 8, 5]
                };
                updateServicesChart(fallbackData);
            }
        }

        // Update services chart with new data
        function updateServicesChart(data) {
            if (data.labels && data.data) {
                servicesChartData.labels = data.labels;
                servicesChartData.datasets[0].data = data.data;
                
                if (servicesChart) {
                    servicesChart.update();
                }
            }
        }

        // Event listeners
        document.addEventListener('DOMContentLoaded', function() {
            initChart();
            initServicesChart();
            fetchChartData(30); // Load initial data
            fetchServicesData(30); // Load services data
            
            // Revenue chart period selector
            document.getElementById('chartPeriod').addEventListener('change', function() {
                fetchChartData(parseInt(this.value));
            });
            
            // Revenue chart refresh button
            document.getElementById('refreshChart').addEventListener('click', function() {
                const period = parseInt(document.getElementById('chartPeriod').value);
                fetchChartData(period);
            });

            // Services chart period selector
            document.getElementById('servicesPeriod').addEventListener('change', function() {
                const selectedPeriod = parseInt(this.value);
                console.log('Services period changed to:', selectedPeriod);
                fetchServicesData(selectedPeriod);
            });
        });

        // Export functionality
        document.querySelector('button:has(.fa-download)').addEventListener('click', function() {
            // Get data from both charts
            const revenuePeriod = document.getElementById('chartPeriod').value;
            const servicesPeriod = document.getElementById('servicesPeriod').value;
            const revenueLabels = chartData.labels;
            const revenueData = chartData.datasets[0].data;
            const servicesLabels = servicesChartData.labels;
            const servicesData = servicesChartData.datasets[0].data;
            
            let csvContent = "data:text/csv;charset=utf-8,";
            
            // Revenue section
            csvContent += "REVENUE TREND\n";
            csvContent += `Period: Last ${revenuePeriod} days\n`;
            csvContent += "Period,Revenue\n";
            
            for (let i = 0; i < revenueLabels.length; i++) {
                csvContent += `${revenueLabels[i]},${revenueData[i]}\n`;
            }
            
            // Empty line separator
            csvContent += "\n";
            
            // Services section
            csvContent += "MOST POPULAR SERVICES\n";
            csvContent += `Period: ${servicesPeriod <= 7 ? 'This Week' : servicesPeriod <= 30 ? 'This Month' : 'Last 3 Months'}\n`;
            csvContent += "Service,Bookings\n";
            
            for (let i = 0; i < servicesLabels.length; i++) {
                csvContent += `${servicesLabels[i]},${servicesData[i]}\n`;
            }
            
            // Download CSV
            const encodedUri = encodeURI(csvContent);
            const link = document.createElement("a");
            link.setAttribute("href", encodedUri);
            link.setAttribute("download", `J4WIN_Massage_Reports_${revenuePeriod}days_${new Date().toISOString().split('T')[0]}.csv`);
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        });
    </script>

    <!-- Enhanced Scrollable Effects Styles -->
    <style>
        /* Custom scrollbar styling */
        .scrollable-container {
            scroll-behavior: smooth;
            scrollbar-width: thin;
            scrollbar-color: #cbd5e0 #f7fafc;
        }

        .scrollable-container::-webkit-scrollbar {
            width: 8px;
        }

        .scrollable-container::-webkit-scrollbar-track {
            background: #f7fafc;
            border-radius: 4px;
        }

        .scrollable-container::-webkit-scrollbar-thumb {
            background: #cbd5e0;
            border-radius: 4px;
            transition: background-color 0.2s ease;
        }

        .scrollable-container::-webkit-scrollbar-thumb:hover {
            background: #a0aec0;
        }

        /* Fade effect for scrolled content */
        .scrollable-container::before {
            content: '';
            position: sticky;
            top: 0;
            left: 0;
            right: 0;
            height: 20px;
            background: linear-gradient(to bottom, rgba(255,255,255,1) 0%, rgba(255,255,255,0) 100%);
            z-index: 5;
            pointer-events: none;
        }

        .scrollable-container::after {
            content: '';
            position: sticky;
            bottom: 0;
            left: 0;
            right: 0;
            height: 20px;
            background: linear-gradient(to top, rgba(255,255,255,1) 0%, rgba(255,255,255,0) 100%);
            z-index: 5;
            pointer-events: none;
        }

        /* Scroll indicator */
        .scroll-indicator {
            position: fixed;
            top: 0;
            left: 0;
            height: 3px;
            background: linear-gradient(90deg, #3b82f6, #8b5cf6);
            z-index: 1000;
            transition: width 0.1s ease;
        }

        /* Card hover effects for better scroll interaction */
        .card {
            transition: all 0.3s ease;
            transform: translateY(0);
        }

        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }

        /* Smooth animations for content */
        .fade-in-up {
            animation: fadeInUp 0.6s ease forwards;
            opacity: 0;
            transform: translateY(20px);
        }

        @keyframes fadeInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Stagger animation delays */
        .card:nth-child(1) { animation-delay: 0.1s; }
        .card:nth-child(2) { animation-delay: 0.2s; }
        .card:nth-child(3) { animation-delay: 0.3s; }
    </style>

    <!-- Scroll Progress Indicator Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Create scroll progress indicator
            const scrollIndicator = document.createElement('div');
            scrollIndicator.className = 'scroll-indicator';
            document.body.appendChild(scrollIndicator);

            const scrollContainer = document.querySelector('.scrollable-container');
            
            // Update scroll progress
            function updateScrollProgress() {
                const scrollTop = scrollContainer.scrollTop;
                const scrollHeight = scrollContainer.scrollHeight - scrollContainer.clientHeight;
                const scrollProgress = (scrollTop / scrollHeight) * 100;
                scrollIndicator.style.width = scrollProgress + '%';
            }

            // Add scroll event listener
            scrollContainer.addEventListener('scroll', updateScrollProgress);

            // Add fade-in animation to cards
            const cards = document.querySelectorAll('.card');
            cards.forEach(card => {
                card.classList.add('fade-in-up');
            });

            // Intersection Observer for scroll animations
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }
                });
            }, observerOptions);

            // Observe all cards and chart container
            cards.forEach(card => observer.observe(card));
            const chartContainer = document.querySelector('.card:has(canvas)');
            if (chartContainer) {
                observer.observe(chartContainer);
            }
        });
    </script>
@endsection
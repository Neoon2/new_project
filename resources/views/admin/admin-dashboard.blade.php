@extends('admin.layouts.app')

@php
$activeRoute = 'admin.dashboard';
@endphp

@section('content')
<style>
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

  /* Enhanced responsive design */
  .dashboard-container {
    padding: 1rem;
    max-width: 100vw;
    overflow-x: hidden;
    height: 100vh;
    overflow-y: auto;
    -webkit-overflow-scrolling: touch;
  }

  /* Card responsive improvements */
  .dashboard-card {
    transition: all 0.3s ease;
    min-height: 120px;
  }

  @media (max-width: 1024px) {
    .dashboard-container {
      padding: 0.75rem;
      height: calc(100vh - 60px);
    }
  }

  @media (max-width: 768px) {
    .dashboard-container {
      padding: 0.5rem;
      height: calc(100vh - 70px);
    }
    
    .dashboard-card {
      min-height: 100px;
    }
    
    .card-metric {
      font-size: 1.25rem;
    }
    
    .responsive-table {
      display: block;
      overflow-x: auto;
      white-space: nowrap;
      -webkit-overflow-scrolling: touch;
    }
    
    .responsive-table table {
      min-width: 400px;
    }
    
    .responsive-table th,
    .responsive-table td {
      padding: 8px 4px;
      font-size: 0.875rem;
    }
  }

  @media (max-width: 640px) {
    .dashboard-card {
      min-height: 90px;
    }
    
    .card-metric {
      font-size: 1.125rem;
    }
    
    .chart-container {
      height: 180px;
    }
  }

  @media (max-width: 480px) {
    .dashboard-container {
      padding: 0.25rem;
      height: calc(100vh - 80px);
    }
    
    .dashboard-card {
      min-height: 80px;
      padding: 0.75rem !important;
    }
    
    .card-metric {
      font-size: 1rem;
    }
    
    .responsive-table th,
    .responsive-table td {
      padding: 6px 2px;
      font-size: 0.75rem;
    }
    
    .chart-container {
      height: 160px;
    }
    
    /* Branch filter responsive */
    #branchFilter {
      font-size: 0.75rem;
      padding: 0.25rem 0.5rem;
    }
  }

  @media (max-width: 375px) {
    .dashboard-card {
      min-height: 70px;
      padding: 0.5rem !important;
    }
    
    .card-metric {
      font-size: 0.875rem;
    }
    
    .responsive-table th,
    .responsive-table td {
      padding: 4px 1px;
      font-size: 0.7rem;
    }
    
    .chart-container {
      height: 140px;
    }
  }

  /* Chart container responsive */
  .chart-container {
    position: relative;
    height: 160px;
    width: 100%;
  }

  /* Grid responsive improvements */
  .dashboard-grid {
    display: grid;
    gap: 1rem;
  }

  @media (min-width: 640px) {
    .dashboard-grid {
      gap: 1.5rem;
    }
  }

  /* Ensure proper spacing on mobile */
  @media (max-width: 640px) {
    .dashboard-grid {
      gap: 0.75rem;
    }
  }

  @media (max-width: 480px) {
    .dashboard-grid {
      gap: 0.5rem;
    }
  }
</style>

<div class="dashboard-container">
<!-- Cards Grid -->
<section class="dashboard-grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3">
  <!-- Bookings Card -->
  <article class="dashboard-card bg-white border border-gray-200 rounded-lg p-3 sm:p-4 shadow-sm">
    <header class="flex justify-between items-center">
      <h3 class="text-gray-600 font-semibold text-sm sm:text-base">Bookings</h3>
      <span class="w-6 h-6 sm:w-7 sm:h-7 rounded-full bg-purple-100 text-purple-600 flex items-center justify-center text-xs sm:text-sm">
        <i class="fa-solid fa-calendar-check"></i>
      </span>
    </header>
    <div class="mt-3 sm:mt-4">
      <div class="text-xl sm:text-2xl font-bold">{{$dailyAppointments}} <span class="text-xs sm:text-sm text-gray-500">today</span></div>
      <ul class="mt-2 space-y-1 sm:space-y-2">
        <li class="flex justify-between text-gray-600 text-sm">
          <span>Upcoming</span>
          <strong>{{$upcomingAppointments}}</strong>
        </li>
        <li class="flex justify-between text-gray-600 text-sm">
          <span>On Going Session</span>
          <strong>{{$confirmedAppointments}}</strong>
        </li>
        <li class="flex justify-between text-gray-600 text-sm">
          <span>Cancelled</span>
          <strong>{{$pendingAppointments}}</strong>
        </li>
        <li class="flex justify-between text-gray-600 text-sm">
          <span>Completed</span>
          <strong>{{$cancelledAppointments}}</strong>
        </li>
      </ul>
    </div>
  </article>

  <!-- Best Selling Users Card -->
  <article class="dashboard-card bg-white border border-gray-200 rounded-lg p-3 sm:p-4 shadow-sm">
    <header class="flex justify-between items-center">
      <h3 class="text-gray-600 font-semibold text-sm sm:text-base">Best Selling Service</h3>
      <span class="w-6 h-6 sm:w-7 sm:h-7 rounded-full bg-yellow-100 text-yellow-600 flex items-center justify-center text-xs sm:text-sm">
        <i class="fa-solid fa-star"></i>
      </span>
    </header>
    <div class="mt-3 sm:mt-4" id="best-selling-services">
      <!-- Loading state -->
      <div id="services-loading" class="text-center py-4">
        <i class="fa-solid fa-spinner fa-spin text-gray-400"></i>
        <div class="text-xs text-gray-500 mt-1">Loading services...</div>
      </div>
      
      <!-- Services content (initially hidden) -->
      <div id="services-content" class="hidden">
        <div class="font-bold text-sm sm:text-base" id="most-popular-name">{{ $mostPopularService }}</div>
        <div class="text-xs sm:text-sm text-gray-500" id="most-popular-price">₱{{ number_format($mostPopularPrice) }} for 2 hours</div>
        <div class="text-green-600 mt-2 text-sm" id="most-popular-count">~ <strong>{{$mostPopularCount}} bookings</strong> this week</div>
        <div class="mt-3 sm:mt-4 space-y-1 sm:space-y-2">
          <div class="flex justify-between text-gray-600 text-xs sm:text-sm">
            <span class="truncate pr-2" id="second-popular-name">{{ $secondMostPopularService }}</span>
            <strong class="flex-shrink-0" id="second-popular-count">{{ $secondMostPopularCount }} bookings</strong>
          </div>
          <div class="flex justify-between text-gray-600 text-xs sm:text-sm">
            <span class="truncate pr-2" id="third-popular-name">{{ $thirdMostPopularService }}</span>
            <strong class="flex-shrink-0" id="third-popular-count">{{ $thirdMostPopularCount }} bookings</strong>
          </div>
        </div>
      </div>
      
      <!-- Error state -->
      <div id="services-error" class="hidden text-center py-4">
        <i class="fa-solid fa-exclamation-triangle text-red-400"></i>
        <div class="text-xs text-red-500 mt-1">Failed to load services data</div>
        <button onclick="loadBestSellingServices()" class="text-xs text-blue-600 hover:text-blue-800 mt-1">Retry</button>
      </div>
    </div>
  </article>

  <!-- New Visitors Card -->
  <article class="bg-white border border-gray-200 rounded-lg p-3 sm:p-4 shadow-sm sm:col-span-2 xl:col-span-1">
    <header class="flex justify-between items-center">
      <h3 class="text-gray-600 font-semibold text-sm sm:text-base">New Visitors</h3>
      <span class="w-6 h-6 sm:w-7 sm:h-7 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center text-xs sm:text-sm">
        <i class="fa-solid fa-users"></i>
      </span>
    </header>
    <div class="mt-3 sm:mt-4">
      <div class="text-xl sm:text-2xl font-bold">{{$newUsersToday}} <span class="text-xs sm:text-sm text-gray-500">today</span></div>
      <div class="text-green-600 mt-2">
        <span class="text-gray-500 text-xs sm:text-sm">
          <span class="{{ ($newUsersToday - $newUsersYesterday) > 0 ? 'text-green-600' : 'text-red-600' }}">
            {{ ($newUsersToday - $newUsersYesterday) > 0 ? '+' : '' }}{{$newUsersToday - $newUsersYesterday}} from yesterday
          </span>
        </span>
      </div>
      <div class="mt-3 sm:mt-4 bg-gray-200 rounded-full h-2">
        <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $weeklyProgress }}%;"></div>
      </div>
      <div class="flex justify-between text-xs sm:text-sm text-gray-500 mt-2">
        <span>Weekly target</span>
        <strong>{{ $newUsersThisWeek }}/{{ $weeklyTarget }} visitors</strong>
      </div>
    </div>
  </article>
</section>

<!-- Charts Section -->
<section class="dashboard-grid grid-cols-1 lg:grid-cols-2 mt-6 sm:mt-8">
  <!-- Today's Completed Appointment Quota -->
  <article class="dashboard-card bg-white border border-gray-200 rounded-lg p-2 sm:p-3 shadow-sm">
    <header class="flex justify-between items-center mb-2">
      <div>
        <h3 class="text-gray-600 font-semibold text-xs sm:text-sm">Today's Appointment Quota</h3>
        <p class="text-xs text-gray-500">Revenue from completed bookings only</p>
      </div>
      <div class="flex items-center gap-1">
        <button id="refreshQuota" class="text-xs text-blue-600 hover:text-blue-800 p-1 rounded" title="Refresh Data">
          <i class="fa-solid fa-refresh"></i>
        </button>
        <select id="branchFilter" class="text-xs border border-gray-300 rounded-md px-1 py-1 bg-white focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-transparent">
          <option value="">All Branches</option>
          @foreach($branches as $branch)
            <option value="{{ $branch }}">{{ $branch }}</option>
          @endforeach
        </select>
      </div>
    </header>
    <div class="mt-2 responsive-table">
      <div class="overflow-x-auto max-h-48 overflow-y-auto">
        <table class="w-full text-left text-xs text-gray-600 min-w-full">
          <thead class="sticky top-0 bg-white">
            <tr>
              <th class="pb-1 font-medium">Therapist</th>
              <th class="pb-1 font-medium text-center">Hrs</th>
              <th class="pb-1 font-medium text-right">Amount</th>
            </tr>
          </thead>
          <tbody id="therapistTableBody">
            @foreach($todayTherapistData['therapists'] as $therapist)
            <tr class="border-b border-gray-100" data-branch="{{ $therapist['branch'] ?? '' }}">
              <td class="py-1 truncate max-w-0">{{ $therapist['name'] }}</td>
              <td class="py-1 text-center">{{ $therapist['hours'] }}</td>
              <td class="py-1 text-right">₱{{ number_format($therapist['amount']) }}</td>
            </tr>
            @endforeach
          </tbody>
          <tfoot id="therapistTableFooter" class="sticky bottom-0 bg-white">
            <tr class="font-semibold border-t-2 border-gray-300">
              <td class="py-1">Total:</td>
              <td class="py-1 text-center" id="totalHours">{{ $todayTherapistData['totals']['hours'] }}</td>
              <td class="py-1 text-right" id="totalAmount">₱{{ number_format($todayTherapistData['totals']['amount']) }}</td>
            </tr>
          </tfoot>
        </table>
      </div>
    </div>
  </article>

  <!-- Weekly Appointment Quota -->
  <article class="dashboard-card bg-white border border-gray-200 rounded-lg p-2 sm:p-3 shadow-sm">
    <header class="flex justify-between items-center">
      <h3 class="text-gray-600 font-semibold text-xs sm:text-sm">Weekly Appointment Quota</h3>
      <div class="relative">
        <select id="weeklyDateRange" class="text-xs px-1 py-1 border border-gray-300 rounded-md bg-white text-gray-700 focus:outline-none focus:ring-1 focus:ring-orange-500 focus:border-orange-500">
          <option value="current">Current Week</option>
          <option value="last">Last Week</option>
          <option value="2weeks">2 Weeks Ago</option>
          <option value="3weeks">3 Weeks Ago</option>
          <option value="month">This Month</option>
        </select>
      </div>
    </header>
    <div class="mt-2">
      <div class="chart-container h-40">
        <canvas id="weeklyChart" class="w-full h-full"></canvas>
      </div>
    </div>
  </article>

  <!-- Empty space to maintain layout -->
  <div class="hidden lg:block"></div>
</section>

<script>
  document.addEventListener('DOMContentLoaded', () => {
    // Sidebar active handling: hover to preview active; click to persist
    const nav = document.querySelector('.nav');
    const navItems = Array.from(document.querySelectorAll('.nav .nav-item'));
    let clickedActive = document.querySelector('.nav .nav-item.active') || null;

    function setActive(item) {
      navItems.forEach(i => i.classList.remove('active'));
      if (item) item.classList.add('active');
    }

    function restoreClicked() {
      setActive(clickedActive);
    }

    navItems.forEach(item => {
      item.addEventListener('mouseenter', () => setActive(item));
      item.addEventListener('mouseleave', () => restoreClicked());
      item.addEventListener('click', (e) => {
        e.preventDefault();
        clickedActive = item;
        setActive(item);
      });
    });

    if (nav) {
      nav.addEventListener('mouseleave', () => restoreClicked());
    }

    const ctx = document.getElementById('weeklyChart');
    if (!ctx || !window.Chart) return;

    // Use solid orange color instead of gradient
    const solidOrange = 'rgba(153, 51, 0, 0.9)';

    // Initialize chart with current week data
    let weeklyChart;
    
    function initializeChart() {
      const weeklyData = @json($weeklyAppointmentData);
      const labels = weeklyData.map(item => item.day);
      const appointmentCounts = weeklyData.map(item => item.count);
      
      const data = {
        labels: labels,
        datasets: [{
          label: 'Appointments',
          data: appointmentCounts,
          backgroundColor: solidOrange,
          borderRadius: 6,
          borderSkipped: false,
          hoverBackgroundColor: 'rgba(179, 64, 0, 0.95)'
        }]
      };

      weeklyChart = new Chart(ctx, {
        type: 'bar',
        data,
        options: {
          responsive: true,
          maintainAspectRatio: false,
          scales: {
            x: {
              grid: {
                display: false
              },
              ticks: {
                color: '#6b7a85',
                font: {
                  size: window.innerWidth < 640 ? 10 : 12
                }
              }
            },
            y: {
              beginAtZero: true,
              max: Math.max(...appointmentCounts, 10) + 5,
              grid: {
                color: '#eef4f6'
              },
              ticks: {
                color: '#6b7a85',
                stepSize: Math.ceil(Math.max(...appointmentCounts, 10) / 10),
              font: {
                size: window.innerWidth < 640 ? 10 : 12
              }
            }
          }
        },
        plugins: {
          legend: {
            display: false
          },
          tooltip: {
            backgroundColor: '#1b1f23',
            padding: 10,
            cornerRadius: 8,
            callbacks: {
              label: (ctx) => ` ${ctx.parsed.y} bookings`
            }
          }
        },
        layout: {
          padding: {
            left: window.innerWidth < 640 ? 4 : 8,
            right: window.innerWidth < 640 ? 4 : 8,
            top: window.innerWidth < 640 ? 4 : 8,
            bottom: 0
          }
        },
        datasets: {
          bar: {
            barThickness: window.innerWidth < 640 ? 16 : 26,
            maxBarThickness: window.innerWidth < 640 ? 20 : 32,
            categoryPercentage: 0.7,
            barPercentage: 0.9
          }
        }
      }
    });
    }

    // Function to update chart data
    async function updateWeeklyChart(period) {
      try {
        const response = await fetch(`/admin/dashboard/weekly-data?period=${period}`, {
          method: 'GET',
          headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
          }
        });

        if (!response.ok) {
          throw new Error(`HTTP error! status: ${response.status}`);
        }

        const data = await response.json();
        
        // Update chart data
        weeklyChart.data.labels = data.labels;
        weeklyChart.data.datasets[0].data = data.data;
        
        // Update y-axis max based on new data
        const maxValue = Math.max(...data.data, 10);
        weeklyChart.options.scales.y.max = maxValue + 5;
        weeklyChart.options.scales.y.ticks.stepSize = Math.ceil(maxValue / 10);
        
        weeklyChart.update();
        
      } catch (error) {
        console.error('Error updating weekly chart:', error);
      }
    }

    // Date range dropdown change handler
    document.getElementById('weeklyDateRange').addEventListener('change', function() {
      const selectedPeriod = this.value;
      updateWeeklyChart(selectedPeriod);
    });

    // Initialize chart
    initializeChart();

    // Handle responsive chart updates
    window.addEventListener('resize', () => {
      if (weeklyChart) {
        weeklyChart.options.layout.padding.left = window.innerWidth < 640 ? 4 : 8;
        weeklyChart.options.layout.padding.right = window.innerWidth < 640 ? 4 : 8;
        weeklyChart.options.layout.padding.top = window.innerWidth < 640 ? 4 : 8;
        weeklyChart.options.datasets.bar.barThickness = window.innerWidth < 640 ? 16 : 26;
        weeklyChart.options.datasets.bar.maxBarThickness = window.innerWidth < 640 ? 20 : 32;
        weeklyChart.options.scales.x.ticks.font.size = window.innerWidth < 640 ? 10 : 12;
        weeklyChart.options.scales.y.ticks.font.size = window.innerWidth < 640 ? 10 : 12;
        weeklyChart.update();
      }
    });

    // Branch filter functionality for Today's Appointment Quota
    document.getElementById('branchFilter').addEventListener('change', function() {
      const selectedBranch = this.value;
      const tableRows = document.querySelectorAll('#therapistTableBody tr');
      
      let totalHours = 0;
      let totalAmount = 0;
      
      tableRows.forEach(row => {
        const rowBranch = row.getAttribute('data-branch');
        
        if (selectedBranch === '' || rowBranch === selectedBranch) {
          row.style.display = '';
          
          // Add to totals
          const hours = parseInt(row.children[1].textContent) || 0;
          const amount = parseInt(row.children[2].textContent.replace(/[₱,]/g, '')) || 0;
          
          totalHours += hours;
          totalAmount += amount;
        } else {
          row.style.display = 'none';
        }
      });
      
      // Update totals
      document.getElementById('totalHours').textContent = totalHours;
      document.getElementById('totalAmount').textContent = '₱' + totalAmount.toLocaleString();
    });

    // Load best selling services data
    loadBestSellingServices();

    // Add refresh quota functionality
    document.getElementById('refreshQuota').addEventListener('click', function() {
      refreshQuotaData();
    });
  });

  // Function to refresh quota data
  async function refreshQuotaData() {
    const refreshBtn = document.getElementById('refreshQuota');
    const branchFilter = document.getElementById('branchFilter');
    const selectedBranch = branchFilter.value;
    
    // Show loading state
    refreshBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i>';
    refreshBtn.disabled = true;
    
    try {
      const response = await fetch(`/admin/dashboard/therapist-quota?branch=${selectedBranch}`, {
        method: 'GET',
        headers: {
          'X-Requested-With': 'XMLHttpRequest',
          'Accept': 'application/json',
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
        }
      });

      if (!response.ok) {
        throw new Error(`HTTP error! status: ${response.status}`);
      }

      const result = await response.json();
      
      if (result.success) {
        updateQuotaTable(result.data);
      } else {
        console.error('Failed to refresh quota data:', result.message);
      }

    } catch (error) {
      console.error('Error refreshing quota data:', error);
    } finally {
      // Reset button state
      refreshBtn.innerHTML = '<i class="fa-solid fa-refresh"></i>';
      refreshBtn.disabled = false;
    }
  }

  // Function to update quota table with new data
  function updateQuotaTable(data) {
    const tableBody = document.getElementById('therapistTableBody');
    const totalHours = document.getElementById('totalHours');
    const totalAmount = document.getElementById('totalAmount');
    
    // Clear existing rows
    tableBody.innerHTML = '';
    
    // Add new rows
    data.therapists.forEach(therapist => {
      const row = document.createElement('tr');
      row.className = 'border-b border-gray-100';
      row.setAttribute('data-branch', therapist.branch || '');
      
      row.innerHTML = `
        <td class="py-2 truncate max-w-0">${therapist.name}</td>
        <td class="py-2 text-center">${therapist.hours}</td>
        <td class="py-2 text-right">₱${therapist.amount.toLocaleString()}</td>
      `;
      
      tableBody.appendChild(row);
    });
    
    // Update totals
    totalHours.textContent = data.totals.hours;
    totalAmount.textContent = '₱' + data.totals.amount.toLocaleString();
    
    // Reapply branch filter if one is selected
    const branchFilter = document.getElementById('branchFilter');
    if (branchFilter.value) {
      branchFilter.dispatchEvent(new Event('change'));
    }
  }

  // Function to load best selling services data
  async function loadBestSellingServices() {
    const loadingEl = document.getElementById('services-loading');
    const contentEl = document.getElementById('services-content');
    const errorEl = document.getElementById('services-error');

    // Show loading state
    loadingEl.classList.remove('hidden');
    contentEl.classList.add('hidden');
    errorEl.classList.add('hidden');

    try {
      const response = await fetch('/admin/dashboard/services-data?period=7', {
        method: 'GET',
        headers: {
          'X-Requested-With': 'XMLHttpRequest',
          'Accept': 'application/json',
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
        }
      });

      if (!response.ok) {
        throw new Error(`HTTP error! status: ${response.status}`);
      }

      const data = await response.json();

      // Update most popular service
      document.getElementById('most-popular-name').textContent = data.mostPopular.name;
      document.getElementById('most-popular-price').textContent = `₱${data.mostPopular.price.toLocaleString()} for 2 hours`;
      document.getElementById('most-popular-count').innerHTML = `~ <strong>${data.mostPopular.count} bookings</strong> this week`;

      // Update second most popular service
      document.getElementById('second-popular-name').textContent = data.secondMostPopular.name;
      document.getElementById('second-popular-count').textContent = `${data.secondMostPopular.count} bookings`;

      // Update third most popular service
      document.getElementById('third-popular-name').textContent = data.thirdMostPopular.name;
      document.getElementById('third-popular-count').textContent = `${data.thirdMostPopular.count} bookings`;

      // Show content and hide loading
      loadingEl.classList.add('hidden');
      contentEl.classList.remove('hidden');

    } catch (error) {
      console.error('Error loading best selling services:', error);
      
      // Show error state
      loadingEl.classList.add('hidden');
      errorEl.classList.remove('hidden');
    }
  }
</script>
</section>
</main>
</div>

@endsection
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

  /* Responsive table styles */
  @media (max-width: 768px) {
    .responsive-table {
      display: block;
      overflow-x: auto;
      white-space: nowrap;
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

  @media (max-width: 480px) {
    .card-metric {
      font-size: 1.25rem;
    }
    
    .responsive-table th,
    .responsive-table td {
      padding: 6px 2px;
      font-size: 0.8rem;
    }
  }

  /* Chart container responsive */
  .chart-container {
    position: relative;
    height: 200px;
  }

  @media (max-width: 640px) {
    .chart-container {
      height: 180px;
    }
  }

  @media (max-width: 480px) {
    .chart-container {
      height: 160px;
    }
  }
</style>

<!-- Cards Grid -->
<section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4 sm:gap-6">
  <!-- Bookings Card -->
  <article class="bg-white border border-gray-200 rounded-lg p-3 sm:p-4 shadow-sm">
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

  <!-- Best Selling Service Card -->
  <article class="bg-white border border-gray-200 rounded-lg p-3 sm:p-4 shadow-sm">
    <header class="flex justify-between items-center">
      <h3 class="text-gray-600 font-semibold text-sm sm:text-base">Best Selling Service</h3>
      <span class="w-6 h-6 sm:w-7 sm:h-7 rounded-full bg-yellow-100 text-yellow-600 flex items-center justify-center text-xs sm:text-sm">
        <i class="fa-solid fa-star"></i>
      </span>
    </header>
    <div class="mt-3 sm:mt-4">
      <div class="font-bold text-sm sm:text-base">{{ $mostPopularService }}</div>
      <div class="text-xs sm:text-sm text-gray-500">₱{{ number_format($mostPopularPrice) }} for 2 hours</div>
      <div class="text-green-600 mt-2 text-sm">~ <strong>{{$mostPopularCount}} bookings</strong> this week</div>
      <div class="mt-3 sm:mt-4 space-y-1 sm:space-y-2">
        <div class="flex justify-between text-gray-600 text-xs sm:text-sm">
          <span class="truncate pr-2">{{ $secondMostPopularService }}</span>
          <strong class="flex-shrink-0">{{ $secondMostPopularCount }} bookings</strong>
        </div>
        <div class="flex justify-between text-gray-600 text-xs sm:text-sm">
          <span class="truncate pr-2">{{ $thirdMostPopularService }}</span>
          <strong class="flex-shrink-0">{{ $thirdMostPopularCount }} bookings</strong>
        </div>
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
<section class="grid grid-cols-1 xl:grid-cols-2 gap-4 sm:gap-6 mt-6 sm:mt-8">
  <!-- Today's Appointment Quota -->
  <article class="bg-white border border-gray-200 rounded-lg p-3 sm:p-4 shadow-sm">
    <header>
      <h3 class="text-gray-600 font-semibold text-sm sm:text-base">Today's Appointment Quota</h3>
    </header>
    <div class="mt-3 sm:mt-4 responsive-table">
      <div class="overflow-x-auto">
        <table class="w-full text-left text-xs sm:text-sm text-gray-600 min-w-full">
          <thead>
            <tr class="border-b border-gray-200">
              <th class="pb-2 font-medium">Therapist</th>
              <th class="pb-2 font-medium text-center">Hrs</th>
              <th class="pb-2 font-medium text-right">Amount</th>
              <th class="pb-2 font-medium text-center">Booked</th>
            </tr>
          </thead>
          <tbody>
            @foreach($todayTherapistData['therapists'] as $therapist)
            <tr class="border-b border-gray-100">
              <td class="py-2 truncate max-w-0">{{ $therapist['name'] }}</td>
              <td class="py-2 text-center">{{ $therapist['hours'] }}</td>
              <td class="py-2 text-right">₱{{ number_format($therapist['amount']) }}</td>
              <td class="py-2 text-center">{{ $therapist['booked'] }}</td>
            </tr>
            @endforeach
          </tbody>
          <tfoot>
            <tr class="font-semibold border-t-2 border-gray-300">
              <td class="py-2">Total:</td>
              <td class="py-2 text-center">{{ $todayTherapistData['totals']['hours'] }}</td>
              <td class="py-2 text-right">₱{{ number_format($todayTherapistData['totals']['amount']) }}</td>
              <td class="py-2 text-center">{{ $todayTherapistData['totals']['booked'] }}</td>
            </tr>
          </tfoot>
        </table>
      </div>
    </div>
  </article>

  <!-- Weekly Appointment Quota -->
  <article class="bg-white border border-gray-200 rounded-lg p-3 sm:p-4 shadow-sm">
    <header>
      <h3 class="text-gray-600 font-semibold text-sm sm:text-base">Weekly Appointment Quota</h3>
    </header>
    <div class="mt-3 sm:mt-4">
      <div class="chart-container">
        <canvas id="weeklyChart" class="w-full h-full"></canvas>
      </div>
    </div>
  </article>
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

    const gradient = ctx.getContext('2d').createLinearGradient(0, 0, 0, 200);
    gradient.addColorStop(0, 'rgba(255,138,0,0.6)');
    gradient.addColorStop(1, 'rgba(255,138,0,0.1)');

    // Fetch real weekly appointment data
    const weeklyData = @json($weeklyAppointmentData);
    const labels = weeklyData.map(item => item.day);
    const appointmentCounts = weeklyData.map(item => item.count);
    
    const data = {
      labels: labels,
      datasets: [{
        label: 'Appointments',
        data: appointmentCounts,
        backgroundColor: gradient,
        borderRadius: 6,
        borderSkipped: false,
        hoverBackgroundColor: '#ff9e33'
      }]
    };

    new Chart(ctx, {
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

    // Handle responsive chart updates
    window.addEventListener('resize', () => {
      if (window.Chart && window.Chart.instances.length > 0) {
        const chart = window.Chart.instances[0];
        chart.options.layout.padding.left = window.innerWidth < 640 ? 4 : 8;
        chart.options.layout.padding.right = window.innerWidth < 640 ? 4 : 8;
        chart.options.layout.padding.top = window.innerWidth < 640 ? 4 : 8;
        chart.options.datasets.bar.barThickness = window.innerWidth < 640 ? 16 : 26;
        chart.options.datasets.bar.maxBarThickness = window.innerWidth < 640 ? 20 : 32;
        chart.options.scales.x.ticks.font.size = window.innerWidth < 640 ? 10 : 12;
        chart.options.scales.y.ticks.font.size = window.innerWidth < 640 ? 10 : 12;
        chart.update();
      }
    });
  });
</script>
</section>
</main>
</div>

@endsection
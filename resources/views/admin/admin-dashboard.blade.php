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
</style>

<!-- Cards Grid -->
<section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
  <!-- Bookings Card -->
  <article class="bg-white border border-gray-200 rounded-lg p-4 shadow-sm">
    <header class="flex justify-between items-center">
      <h3 class="text-gray-600 font-semibold">Bookings</h3>
      <span class="w-7 h-7 rounded-full bg-purple-100 text-purple-600 flex items-center justify-center">
        <i class="fa-solid fa-calendar-check"></i>
      </span>
    </header>
    <div class="mt-4">
      <div class="text-2xl font-bold">{{$dailyAppointments}} <span class="text-sm text-gray-500">today</span></div>
      <ul class="mt-2 space-y-2">
        <li class="flex justify-between text-gray-600">
          <span>Upcoming (2 hrs)</span>
          <strong>{{$upcomingAppointments}}</strong>
        </li>
        <li class="flex justify-between text-gray-600">
          <span>Confirmed</span>
          <strong>{{$confirmedAppointments}}</strong>
        </li>
        <li class="flex justify-between text-gray-600">
          <span>Pending</span>
          <strong>{{$pendingAppointments}}</strong>
        </li>
        <li class="flex justify-between text-gray-600">
          <span>Cancelled</span>
          <strong>{{$cancelledAppointments}}</strong>
        </li>
      </ul>
    </div>
  </article>

  <!-- Best Selling Service Card -->
  <article class="bg-white border border-gray-200 rounded-lg p-4 shadow-sm">
    <header class="flex justify-between items-center">
      <h3 class="text-gray-600 font-semibold">Best Selling Service</h3>
      <span class="w-7 h-7 rounded-full bg-yellow-100 text-yellow-600 flex items-center justify-center">
        <i class="fa-solid fa-star"></i>
      </span>
    </header>
    <div class="mt-4">

      @php
      $serviceDisplayName = match($mostPopularService) {
      'thai' => 'Thai',
      'swedish' => 'Swedish',
      'combination' => 'Combination Massage',
      default => $mostPopularService,
      };

      // Assign cost based on service
      $serviceCost = match($mostPopularService) {
      'thai' => '1000 for 2 hours',
      'swedish' => '1000 for 2 hours',
      'combination' => '1000 for 2 hours',
      default => 'N/A',
      };
      @endphp
      <div class="font-bold">{{ $serviceDisplayName }}</div>
      <div class="text-sm text-gray-500">₱{{ $serviceCost }}</div>
      <div class="text-green-600 mt-2">~ <strong>{{$mostPopularCount}} bookings</strong> this week</div>
      <div class="mt-4 space-y-2">
        <div class="flex justify-between text-gray-600">
          @php
          $secondMostPopularServiceName = match($secondMostPopularService) {
          'thai' => 'Thai',
          'swedish' => 'Swedish',
          'combination' => 'Combination Massage',
          default => $secondMostPopularService,
          };
          @endphp
          <span>{{ $secondMostPopularServiceName }}</span>
          <strong>{{ $secondMostPopularCount }} bookings</strong>
        </div>
        <div class="flex justify-between text-gray-600">
          @php
          $thirdMostPopularServiceName = match($thirdMostPopularService) {
          'thai' => 'Thai',
          'swedish' => 'Swedish',
          'combination' => 'Combination Massage',
          default => $thirdMostPopularService,
          };
          @endphp
          <span>{{ $thirdMostPopularServiceName }}</span>
          <strong>{{ $thirdMostPopularCount }} bookings</strong>
        </div>
      </div>
    </div>
  </article>

  <!-- New Visitors Card -->
  <article class="bg-white border border-gray-200 rounded-lg p-4 shadow-sm">
    <header class="flex justify-between items-center">
      <h3 class="text-gray-600 font-semibold">New Visitors</h3>
      <span class="w-7 h-7 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center">
        <i class="fa-solid fa-users"></i>
      </span>
    </header>
    <div class="mt-4">
      <div class="text-2xl font-bold">{{$newUsersToday}} <span class="text-sm text-gray-500">today</span></div>
      <div class="text-green-600 mt-2">
        <span class="text-gray-500">
          <span class="{{ ($newUsersToday - $newUsersYesterday) > 0 ? 'text-green-600' : 'text-red-600' }}">
            {{ ($newUsersToday - $newUsersYesterday) > 0 ? '+' : '' }}{{$newUsersToday - $newUsersYesterday}} from yesterday
          </span>
        </span>
      </div>
      <div class="mt-4 bg-gray-200 rounded-full h-2">
        <div class="bg-blue-600 h-2 rounded-full" style="width: 0%;"></div>
      </div>
      <div class="flex justify-between text-sm text-gray-500 mt-2">
        <span>Weekly target</span>
        <strong>0 visitors</strong>
      </div>
    </div>
  </article>
</section>

<!-- Charts Section -->
<section class="grid grid-cols-1 lg:grid-cols-2 gap-6">
  <!-- Today's Appointment Quota -->
  <article class="bg-white border border-gray-200 rounded-lg p-4 shadow-sm">
    <header>
      <h3 class="text-gray-600 font-semibold">Today's Appointment Quota</h3>
    </header>
    <div class="mt-4">
      <table class="w-full text-left text-sm text-gray-600">
        <thead>
          <tr>
            <th>Therapist</th>
            <th>Hrs</th>
            <th>Amount</th>
            <th>Booked</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>Ms. Aya</td>
            <td>0</td>
            <td>0</td>
            <td>0</td>
          </tr>
          <tr>
            <td>Ms. Snow</td>
            <td>0</td>
            <td>0</td>
            <td>0</td>
          </tr>
          <tr>
            <td>Mr. Howard</td>
            <td>0</td>
            <td>0</td>
            <td>0</td>
          </tr>
          <tr>
            <td>Mr. Nathan</td>
            <td>0</td>
            <td>0</td>
            <td>0</td>
          </tr>
        </tbody>
        <tfoot>
          <tr>
            <td>Total:</td>
            <td>0</td>
            <td>0</td>
            <td>0</td>
          </tr>
        </tfoot>
      </table>
    </div>
  </article>

  <!-- Weekly Appointment Quota -->
  <article class="bg-white border border-gray-200 rounded-lg p-4 shadow-sm">
    <header>
      <h3 class="text-gray-600 font-semibold">Weekly Appointment Quota</h3>
    </header>
    <div class="mt-4">
      <canvas id="weeklyChart" height="140"></canvas>
    </div>
  </article>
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

      const data = {
        labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
        datasets: [{
          label: 'Appointments',
          data: [28, 30, 32, 34, 36, 40, 38],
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
                color: '#6b7a85'
              }
            },
            y: {
              beginAtZero: true,
              max: 50,
              grid: {
                color: '#eef4f6'
              },
              ticks: {
                color: '#6b7a85',
                stepSize: 5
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
              left: 8,
              right: 8,
              top: 8,
              bottom: 0
            }
          },
          datasets: {
            bar: {
              barThickness: 26,
              maxBarThickness: 32,
              categoryPercentage: 0.7,
              barPercentage: 0.9
            }
          }
        }
      });
    });
  </script>
</section>
</main>
</div>

@endsection
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta content="width=device-width, initial-scale=1" name="viewport" />
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Profile</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet" />
  <link rel="icon" type="image/png" href="{{ url('images/icon-logo/icon-j4win.png') }}">
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,400..700;1,400..700&display=swap');
  </style>
  <style>
    /* profile.css */
    body {
      font-family: Inter, system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif;
    }

    .font-lora {
      font-family: 'Arial', cursive;
    }

    /* Hide the default file input */
    input[type="file"] {
      display: none;
    }

    /* Custom scrollbar styling */
    .custom-scrollbar::-webkit-scrollbar {
      width: 6px;
    }
    
    .custom-scrollbar::-webkit-scrollbar-track {
      background: #f7fafc;
      border-radius: 3px;
    }
    
    .custom-scrollbar::-webkit-scrollbar-thumb {
      background: #cbd5e0;
      border-radius: 3px;
    }
    
    .custom-scrollbar::-webkit-scrollbar-thumb:hover {
      background: #a0aec0;
    }
  </style>
</head>

<body class="bg-[#f5f9fc] h-screen overflow-hidden text-gray-900">
  <header class="flex items-center justify-between px-6 py-3 border-b border-gray-200 bg-grey relative">
    <div class="flex items-center space-x-3">
      <!-- Group logo: true size, not rounded, not shadowed -->
      <a href="user-homepage"><img src="{{ url('images/icon-logo/j4winn.png') }} " alt="J4WIN MASSAGE" class="logo-img h-12 w-auto object-contain" style="border-radius:0; box-shadow:none; " /></a>
    </div>
    
      <div class="flex items-center space-x-4">
        <!-- Notification Bell -->
        <div class="relative" id="notifications-dropdown-container">
          <button aria-label="Notifications" class="hover:text-gray-700 focus:outline-none relative" id="notifications-button" type="button">
            <i class="fas fa-bell text-lg"></i>
            <!-- Notification badge (shows when there are notifications) -->
            @if(isset($notifications) && count($notifications) > 0)
            <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full h-4 w-4 flex items-center justify-center" id="notification-badge">{{ count($notifications) }}</span>
            @endif
          </button>
          <div class="hidden absolute right-0 mt-2 w-80 bg-white border border-gray-200 rounded-md shadow-lg z-20" id="notifications-dropdown" role="menu" aria-orientation="vertical" aria-labelledby="notifications-button" tabindex="-1">
            <div class="px-4 py-2 text-sm font-medium text-gray-900 border-b border-gray-200">Notifications</div>
            <div class="max-h-80 overflow-y-auto">
              @if(isset($notifications) && count($notifications) > 0)
                @foreach($notifications as $notification)
                <div class="px-4 py-3 border-b border-gray-100 hover:bg-gray-50 cursor-pointer" onclick="viewNotification('{{ $notification['id'] }}')">
                  <div class="flex items-start space-x-3">
                    <div class="flex-shrink-0">
                      <i class="{{ $notification['icon'] }} {{ $notification['color'] }} text-lg"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                      <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-gray-900 truncate">{{ $notification['title'] }}</p>
                        <p class="text-xs text-gray-500">{{ $notification['time'] }}</p>
                      </div>
                      <p class="text-sm text-gray-600 mt-1">{{ $notification['message'] }}</p>
                      @if($notification['type'] === 'booking_confirmed' || $notification['type'] === 'booking_completed')
                        <div class="mt-2 text-xs text-gray-500">
                          <span class="font-medium">{{ $notification['details']['service'] }}</span> • 
                          {{ $notification['details']['date'] }} at {{ $notification['details']['time'] }}
                        </div>
                      @elseif($notification['type'] === 'booking_summary')
                        <div class="mt-2 flex space-x-4 text-xs">
                          <span class="text-yellow-600">{{ $notification['details']['pending'] }} Pending</span>
                          <span class="text-blue-600">{{ $notification['details']['confirmed'] }} Confirmed</span>
                        </div>
                      @endif
                    </div>
                  </div>
                </div>
                @endforeach
                <div class="px-4 py-2 text-center border-t border-gray-200">
                  <button class="text-sm text-blue-600 hover:text-blue-800 font-medium" onclick="markAllAsRead()">
                    Mark all as read
                  </button>
                </div>
              @else
                <div class="px-4 py-8 text-center">
                  <i class="fas fa-bell-slash text-3xl text-gray-300 mb-2"></i>
                  <p class="text-sm text-gray-500">No new notifications</p>
                </div>
              @endif
            </div>
          </div>
        </div>

        <!-- Settings Dropdown -->
        <div class="relative" id="settings-dropdown-container">
          <button aria-label="Settings" class="hover:text-gray-700 focus:outline-none" id="settings-button" type="button">
            <i class="fas fa-cog text-lg"></i>
          </button>
          <div class="hidden absolute right-0 mt-2 w-40 bg-white border border-gray-200 rounded-md shadow-lg z-20" id="settings-dropdown" role="menu" aria-orientation="vertical" aria-labelledby="settings-button" tabindex="-1">
            <a class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 cursor-pointer select-none" href="user-editprofile" role="menuitem" tabindex="-1" id="settings-profile">Edit Profile</a>
            <form method="POST" action="{{ route('logout') }}">
              @csrf
              <a class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 cursor-pointer select-none" href="{{ route('logout') }}" onclick="event.preventDefault(); this.closest('form').submit();" role="menuitem" tabindex="-1" id="settings-logout">Logout</a>
            </form>
          </div>
        </div>
      </div>
    </div>
  </header>
 <div class="mx-7 mt-4 mb-2">
      <a href="javascript:history.back()" class="px-4 py-2 rounded-full bg-orange-500 hover:bg-orange-600 text-white text-sm flex items-center space-x-2 shadow-md transition-all duration-200 w-fit">
        <i class="fas fa-arrow-left"></i>
        <span>Go Back</span>
      </a>
    </div>
    <script>
  document.addEventListener('DOMContentLoaded', function () {
    const backBtn = document.getElementById('customBackBtn');

    backBtn.addEventListener('click', function (e) {
      e.preventDefault();

      const currentUrl = window.location.href;
      const referrerUrl = document.referrer;

      if (referrerUrl && referrerUrl !== currentUrl) {
        window.history.back(); // Go to the actual referrer
      } else {
        // Same page or no referrer (e.g., direct visit/bookmark)
        window.location.href = "{{ route('user.homepage') }}";
      }
    });
  });
</script>
  </div>
  <main class="max-w-7xl mx-auto px-6 py-6" style="height: calc(100vh - 120px); overflow-y: auto;">
    <section class="flex flex-col md:flex-row items-center md:items-start bg-white rounded-lg shadow-sm p-6 space-y-6 md:space-y-0 md:space-x-6">
      <div class="flex items-center space-x-4 flex-shrink-0 relative">
        <div class="w-20 h-20 rounded-full bg-gray-100 flex items-center justify-center shadow-md border border-gray-300">
          <img src="{{ $user->image ? url($user->image) : url('images/default-profile.jpg') }}" alt="profile" class="w-20 h-20 rounded-full object-cover">
        </div>
        <div>
          <form method="POST" id="nameForm" action="{{ route('edit-name.store') }}">
            @csrf
            <input
              name="name"
              id="nameInput"
              value="{{ ucfirst($user->first_name) }} {{ ucfirst($user->last_name) }}"
              style="all: unset;" />
          </form>
          <p class="text-gray-500 text-xs select-text">New Member</p>
          <script>
            document.getElementById('nameInput').addEventListener('blur', function() {
              const value = this.value.trim();
              if (value !== "") {
                document.getElementById('nameForm').submit();
              }
            });
          </script>
        </div>
      </div>
      <div class="flex flex-col sm:flex-row gap-4 w-full md:w-auto justify-center items-center">
        <div class="flex items-center space-x-3 bg-yellow-100 rounded-lg px-5 py-4 min-w-[140px] justify-center">
          <div class="text-yellow-600 text-xl"><i class="far fa-clock"></i></div>
          <div class="text-center">
            <p class="text-xs text-yellow-700 select-text">Pending</p>
            <p class="font-semibold text-yellow-700 text-lg select-text">{{ $Pending }}</p>
          </div>
        </div>
        <div class="flex items-center space-x-3 bg-blue-100 rounded-lg px-5 py-4 min-w-[140px] justify-center">
          <div class="text-blue-600 text-xl"><i class="far fa-check-circle"></i></div>
          <div class="text-center">
            <p class="text-xs text-blue-700 select-text">Confirmed</p>
            <p class="font-semibold text-blue-700 text-lg select-text">{{ $Confirmed ?? 0 }}</p>
          </div>
        </div>
        <div class="flex items-center space-x-3 bg-red-100 rounded-lg px-5 py-4 min-w-[140px] justify-center">
          <div class="text-red-600 text-xl"><i class="far fa-times-circle"></i></div>
          <div class="text-center">
            <p class="text-xs text-red-700 select-text">Cancelled</p>
            <p class="font-semibold text-red-700 text-lg select-text">{{ $Cancelled ?? 0 }}</p>
          </div>
        </div>
        <div class="flex items-center space-x-3 bg-green-100 rounded-lg px-5 py-4 min-w-[140px] justify-center">
          <div class="text-green-600 text-xl"><i class="far fa-check"></i></div>
          <div class="text-center">
            <p class="text-xs text-green-700 select-text">Completed</p>
            <p class="font-semibold text-green-700 text-lg select-text">{{ $Completed }}</p>
          </div>
        </div>
      </div>
    </section>
    <!-- Booking Management Section with Navigation -->
    <section class="mt-8 bg-white rounded-xl shadow-lg p-6" style="height: calc(100vh - 400px); min-height: 400px;">
      <!-- Navigation Tabs -->
      <div class="flex border-b border-gray-200 mb-6">
        <button class="booking-tab active flex items-center px-4 py-2 text-sm font-medium border-b-2 border-yellow-500 text-yellow-600" data-status="pending">
          <i class="far fa-clock mr-2"></i>
          Pending
        </button>
        <button class="booking-tab flex items-center px-4 py-2 text-sm font-medium border-b-2 border-transparent text-gray-500 hover:text-blue-600 hover:border-blue-300" data-status="confirmed">
          <i class="far fa-check-circle mr-2"></i>
          Confirmed
        </button>
        <button class="booking-tab flex items-center px-4 py-2 text-sm font-medium border-b-2 border-transparent text-gray-500 hover:text-red-600 hover:border-red-300" data-status="cancelled">
          <i class="far fa-times-circle mr-2"></i>
          Cancelled
        </button>
        <button class="booking-tab flex items-center px-4 py-2 text-sm font-medium border-b-2 border-transparent text-gray-500 hover:text-green-600 hover:border-green-300" data-status="completed">
          <i class="far fa-check mr-2"></i>
          Completed
        </button>
      </div>

      <!-- Tab Content -->
      <div class="tab-content" style="height: calc(100% - 80px);">
        
        <!-- Pending Bookings -->
        <div id="pending-content" class="booking-content active h-full overflow-y-auto custom-scrollbar">
          @if(isset($PendingBookings) && $PendingBookings->isNotEmpty())
            <div class="bg-white rounded-lg border border-gray-200">
              <!-- Table Header -->
              <div class="grid grid-cols-6 gap-4 p-4 bg-gray-50 border-b border-gray-200 text-sm font-medium text-gray-700 uppercase tracking-wide">
                <div>SERVICE</div>
                <div>THERAPIST</div>
                <div>TIME</div>
                <div>STATUS</div>
                <div>ACTIONS</div>
                <div></div>
              </div>
              <!-- Table Body -->
              @foreach($PendingBookings as $booking)
              <div class="grid grid-cols-6 gap-4 p-4 border-b border-gray-100 hover:bg-gray-50 transition-colors items-center">
                <div>
                  <div class="font-medium text-gray-900">{{ $booking->service }}</div>
                  <div class="text-sm text-gray-500">{{ $booking->hours }} hrs</div>
                </div>
                <div class="text-gray-700">{{ $booking->therapist ?? 'Not Assigned' }}</div>
                <div class="text-gray-700">{{ \Carbon\Carbon::parse($booking->time)->format('g:i A') }}</div>
                <div>
                  <span class="bg-yellow-100 text-yellow-800 text-xs px-2 py-1 rounded-full font-medium">Pending</span>
                </div>
                <div class="flex space-x-2">
                  <button onclick="viewBooking({{ $booking->id }})" class="bg-blue-500 hover:bg-blue-600 text-white text-xs px-3 py-1 rounded transition-colors">View</button>
                  <button onclick="rescheduleBooking({{ $booking->id }})" class="bg-gray-500 hover:bg-gray-600 text-white text-xs px-3 py-1 rounded transition-colors">Reschedule</button>
                  <button onclick="cancelBooking({{ $booking->id }})" class="bg-red-500 hover:bg-red-600 text-white text-xs px-3 py-1 rounded transition-colors">Cancel</button>
                </div>
                <div></div>
              </div>
              @endforeach
            </div>
          @else
            <div class="flex flex-col items-center justify-center h-full text-gray-500">
              <i class="far fa-clock text-6xl mb-4 text-yellow-300"></i>
              <p class="text-lg font-medium">No Pending Bookings</p>
              <p class="text-sm">All bookings have been processed</p>
            </div>
          @endif
        </div>

        <!-- Confirmed Bookings -->
        <div id="confirmed-content" class="booking-content hidden h-full overflow-y-auto custom-scrollbar">
          @if(isset($ConfirmedBookings) && $ConfirmedBookings->isNotEmpty())
            <div class="bg-white rounded-lg border border-gray-200">
              <!-- Table Header -->
              <div class="grid grid-cols-6 gap-4 p-4 bg-gray-50 border-b border-gray-200 text-sm font-medium text-gray-700 uppercase tracking-wide">
                <div>SERVICE</div>
                <div>THERAPIST</div>
                <div>TIME</div>
                <div>STATUS</div>
                <div>ACTIONS</div>
                <div></div>
              </div>
              <!-- Table Body -->
              @foreach($ConfirmedBookings as $booking)
              <div class="grid grid-cols-6 gap-4 p-4 border-b border-gray-100 hover:bg-gray-50 transition-colors items-center">
                <div>
                  <div class="font-medium text-gray-900">{{ $booking->service }}</div>
                  <div class="text-sm text-gray-500">{{ $booking->hours }} hrs</div>
                </div>
                <div class="text-gray-700">{{ $booking->therapist ?? 'Not Assigned' }}</div>
                <div class="text-gray-700">{{ \Carbon\Carbon::parse($booking->time)->format('g:i A') }}</div>
                <div>
                  <span class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded-full font-medium">On Going Session</span>
                </div>
                <div class="flex space-x-2">
                  <button onclick="viewBooking({{ $booking->id }})" class="bg-blue-500 hover:bg-blue-600 text-white text-xs px-3 py-1 rounded transition-colors">View</button>
                </div>
                <div></div>
              </div>
              @endforeach
            </div>
          @else
            <div class="flex flex-col items-center justify-center h-full text-gray-500">
              <i class="far fa-check-circle text-6xl mb-4 text-blue-300"></i>
              <p class="text-lg font-medium">No Confirmed Bookings</p>
              <p class="text-sm">No bookings have been confirmed yet</p>
            </div>
          @endif
        </div>

        <!-- Cancelled Bookings -->
        <div id="cancelled-content" class="booking-content hidden h-full overflow-y-auto custom-scrollbar">
          @if(isset($CancelledBookings) && $CancelledBookings->isNotEmpty())
            <div class="bg-white rounded-lg border border-gray-200">
              <!-- Table Header -->
              <div class="grid grid-cols-6 gap-4 p-4 bg-gray-50 border-b border-gray-200 text-sm font-medium text-gray-700 uppercase tracking-wide">
                <div>SERVICE</div>
                <div>THERAPIST</div>
                <div>TIME</div>
                <div>STATUS</div>
                <div>ACTIONS</div>
                <div></div>
              </div>
              <!-- Table Body -->
              @foreach($CancelledBookings as $booking)
              <div class="grid grid-cols-6 gap-4 p-4 border-b border-gray-100 hover:bg-gray-50 transition-colors items-center">
                <div>
                  <div class="font-medium text-gray-900">{{ $booking->service }}</div>
                  <div class="text-sm text-gray-500">{{ $booking->hours }} hrs</div>
                </div>
                <div class="text-gray-700">{{ $booking->therapist ?? 'Not Assigned' }}</div>
                <div class="text-gray-700">{{ \Carbon\Carbon::parse($booking->time)->format('g:i A') }}</div>
                <div>
                  <span class="bg-red-100 text-red-800 text-xs px-2 py-1 rounded-full font-medium">Cancelled</span>
                </div>
                <div class="flex space-x-2">
                  <button onclick="viewBooking({{ $booking->id }})" class="bg-blue-500 hover:bg-blue-600 text-white text-xs px-3 py-1 rounded transition-colors">View</button>
                  <button onclick="rebookAppointment({{ $booking->id }})" class="bg-green-500 hover:bg-green-600 text-white text-xs px-3 py-1 rounded transition-colors">Rebook</button>
                </div>
                <div></div>
              </div>
              @endforeach
            </div>
          @else
            <div class="flex flex-col items-center justify-center h-full text-gray-500">
              <i class="far fa-times-circle text-6xl mb-4 text-red-300"></i>
              <p class="text-lg font-medium">No Cancelled Bookings</p>
              <p class="text-sm">No bookings have been cancelled</p>
            </div>
          @endif
        </div>

        <!-- Completed Bookings -->
        <div id="completed-content" class="booking-content hidden h-full overflow-y-auto custom-scrollbar">
          @if(isset($CompletedBookings) && $CompletedBookings->isNotEmpty())
            <div class="bg-white rounded-lg border border-gray-200">
              <!-- Table Header -->
              <div class="grid grid-cols-6 gap-4 p-4 bg-gray-50 border-b border-gray-200 text-sm font-medium text-gray-700 uppercase tracking-wide">
                <div>SERVICE</div>
                <div>THERAPIST</div>
                <div>TIME</div>
                <div>STATUS</div>
                <div>ACTIONS</div>
                <div></div>
              </div>
              <!-- Table Body -->
              @foreach($CompletedBookings as $booking)
              <div class="grid grid-cols-6 gap-4 p-4 border-b border-gray-100 hover:bg-gray-50 transition-colors items-center">
                <div>
                  <div class="font-medium text-gray-900">{{ $booking->service }}</div>
                  <div class="text-sm text-gray-500">{{ $booking->hours }} hrs</div>
                </div>
                <div class="text-gray-700">{{ $booking->therapist ?? 'Not Assigned' }}</div>
                <div class="text-gray-700">{{ \Carbon\Carbon::parse($booking->time)->format('g:i A') }}</div>
                <div>
                  <span class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded-full font-medium">Completed</span>
                </div>
                <div class="flex space-x-1">
                  <button onclick="viewBooking({{ $booking->id }})" class="bg-blue-500 hover:bg-blue-600 text-white text-xs px-2 py-1 rounded transition-colors">View</button>
                  <button onclick="rebookAppointment({{ $booking->id }})" class="bg-green-500 hover:bg-green-600 text-white text-xs px-2 py-1 rounded transition-colors">Rebook</button>
                  <button onclick="writeReview({{ $booking->id }})" class="bg-purple-500 hover:bg-purple-600 text-white text-xs px-2 py-1 rounded transition-colors">Review</button>
                </div>
                <div></div>
              </div>
              @endforeach
            </div>
          @else
            <div class="flex flex-col items-center justify-center h-full text-gray-500">
              <i class="far fa-check text-6xl mb-4 text-green-300"></i>
              <p class="text-lg font-medium">No Completed Bookings</p>
              <p class="text-sm">No bookings have been completed yet</p>
            </div>
          @endif
        </div>

      </div>
    </section>
  </main>

  <!-- View Booking Modal -->
  <div id="viewBookingModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center">
    <div class="bg-white rounded-lg p-6 w-full max-w-2xl mx-4 max-h-[90vh] overflow-y-auto">
      <div class="flex justify-between items-center mb-4">
        <h3 class="text-lg font-semibold text-gray-900">Booking Details</h3>
        <button onclick="closeViewModal()" class="text-gray-400 hover:text-gray-600">
          <i class="fas fa-times text-xl"></i>
        </button>
      </div>
      <div id="bookingDetails">
        <!-- Booking details will be loaded here -->
      </div>
    </div>
  </div>

  <!-- Reschedule Booking Modal -->
  <div id="rescheduleModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center">
    <div class="bg-white rounded-lg p-6 w-full max-w-md mx-4">
      <div class="flex justify-between items-center mb-4">
        <h3 class="text-lg font-semibold text-gray-900">Reschedule Booking</h3>
        <button onclick="closeRescheduleModal()" class="text-gray-400 hover:text-gray-600">
          <i class="fas fa-times text-xl"></i>
        </button>
      </div>
      <form id="rescheduleForm">
        <div class="space-y-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">New Date</label>
            <input type="date" id="newDate" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">New Time</label>
            <input type="time" id="newTime" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
          </div>
          <div class="flex space-x-3 pt-4">
            <button type="button" onclick="submitReschedule()" class="flex-1 bg-blue-500 hover:bg-blue-600 text-white py-2 px-4 rounded-md transition-colors">
              Reschedule
            </button>
            <button type="button" onclick="closeRescheduleModal()" class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-700 py-2 px-4 rounded-md transition-colors">
              Cancel
            </button>
          </div>
        </div>
      </form>
    </div>
  </div>

  <!-- Rebook Modal -->
  <div id="rebookModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center">
    <div class="bg-white rounded-lg p-6 w-full max-w-md mx-4">
      <div class="flex justify-between items-center mb-4">
        <h3 class="text-lg font-semibold text-gray-900">Rebook Appointment</h3>
        <button onclick="closeRebookModal()" class="text-gray-400 hover:text-gray-600">
          <i class="fas fa-times text-xl"></i>
        </button>
      </div>
      <form id="rebookForm">
        <div class="space-y-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Date</label>
            <input type="date" id="rebookDate" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500">
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Time</label>
            <input type="time" id="rebookTime" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500">
          </div>
          <div class="flex space-x-3 pt-4">
            <button type="button" onclick="submitRebook()" class="flex-1 bg-green-500 hover:bg-green-600 text-white py-2 px-4 rounded-md transition-colors">
              Rebook
            </button>
            <button type="button" onclick="closeRebookModal()" class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-700 py-2 px-4 rounded-md transition-colors">
              Cancel
            </button>
          </div>
        </div>
      </form>
    </div>
  </div>

  <!-- Review Modal -->
  <div id="reviewModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center">
    <div class="bg-white rounded-lg p-6 w-full max-w-lg mx-4">
      <div class="flex justify-between items-center mb-4">
        <h3 class="text-lg font-semibold text-gray-900">Write a Review</h3>
        <button onclick="closeReviewModal()" class="text-gray-400 hover:text-gray-600">
          <i class="fas fa-times text-xl"></i>
        </button>
      </div>
      <form id="reviewForm">
        <div class="space-y-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Rating</label>
            <div class="flex space-x-2">
              <div class="star-rating">
                <i class="fas fa-star star cursor-pointer text-gray-300 text-2xl" data-rating="1"></i>
                <i class="fas fa-star star cursor-pointer text-gray-300 text-2xl" data-rating="2"></i>
                <i class="fas fa-star star cursor-pointer text-gray-300 text-2xl" data-rating="3"></i>
                <i class="fas fa-star star cursor-pointer text-gray-300 text-2xl" data-rating="4"></i>
                <i class="fas fa-star star cursor-pointer text-gray-300 text-2xl" data-rating="5"></i>
              </div>
            </div>
            <input type="hidden" id="rating" value="0">
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Review</label>
            <textarea id="reviewText" rows="4" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500" placeholder="Share your experience..."></textarea>
          </div>
          <div class="flex space-x-3 pt-4">
            <button type="button" onclick="submitReview()" class="flex-1 bg-purple-500 hover:bg-purple-600 text-white py-2 px-4 rounded-md transition-colors">
              Submit Review
            </button>
            <button type="button" onclick="closeReviewModal()" class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-700 py-2 px-4 rounded-md transition-colors">
              Cancel
            </button>
          </div>
        </div>
      </form>
    </div>
  </div>

  <script>
    // Global variables for modal functionality
    let currentBookingId = null;

    // Action button functions
    function viewBooking(bookingId) {
      console.log('viewBooking called with ID:', bookingId);
      currentBookingId = bookingId;
      
      // Add CSRF token to headers
      const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
      
      // Fetch booking details via AJAX
      fetch(`/booking/${bookingId}/details`, {
        method: 'GET',
        headers: {
          'X-CSRF-TOKEN': csrfToken,
          'Accept': 'application/json',
          'Content-Type': 'application/json'
        }
      })
        .then(response => {
          console.log('Response status:', response.status);
          return response.json();
        })
        .then(data => {
          console.log('Response data:', data);
          if (data.success) {
            displayBookingDetails(data.booking);
            document.getElementById('viewBookingModal').classList.remove('hidden');
          } else {
            console.error('Server error:', data.message);
            alert('Error loading booking details: ' + (data.message || 'Unknown error'));
          }
        })
        .catch(error => {
          console.error('Network error:', error);
          alert('Error loading booking details: ' + error.message);
        });
    }

    function displayBookingDetails(booking) {
      console.log('Displaying booking details:', booking);
      
      // Calculate pricing - Match customer booking summary logic
      const hours = parseInt(booking.hours) || 0;
      const pax = parseInt(booking.pax) || 0;
      
      // Pricing logic: ₱1000 base service + ₱500 surcharge if exceeding 2 hours
      let totalCost = 1000; // Base service cost
      
      // Add ₱500 surcharge if booking exceeds 2 hours
      if (hours > 2) {
        totalCost += 500;
      }
      
      // Format currency
      const formatCurrency = (amount) => `₱${amount.toLocaleString('en-PH')}`;
      
      // Handle address display
      const address = booking.type === 'home' ? 
        (booking.home_address || 'Not specified') : 
        (booking.hotel_address || 'Not specified');
      
      const detailsHtml = `
        <div class="space-y-4">
          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="block text-sm font-medium text-gray-700">Service</label>
              <p class="text-gray-900">${booking.service || 'Not specified'}</p>
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700">Therapist</label>
              <p class="text-gray-900">${booking.therapist_name || 'Not Assigned'}</p>
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700">Date</label>
              <p class="text-gray-900">${booking.date ? new Date(booking.date).toLocaleDateString() : 'Not specified'}</p>
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700">Time</label>
              <p class="text-gray-900">${booking.time || 'Not specified'}</p>
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700">Duration</label>
              <p class="text-gray-900">${booking.hours || 0} hours</p>
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700">Pax</label>
              <p class="text-gray-900">${booking.pax || 0} person(s)</p>
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700">Branch</label>
              <p class="text-gray-900">${booking.branch || 'Not specified'}</p>
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700">Contact</label>
              <p class="text-gray-900">${booking.contact_number || 'Not specified'}</p>
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700">Status</label>
              <p class="text-gray-900 capitalize">${booking.status || 'Unknown'}</p>
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700">Type</label>
              <p class="text-gray-900 capitalize">${booking.type || 'Not specified'}</p>
            </div>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">Address</label>
            <p class="text-gray-900">${address}</p>
          </div>
          ${booking.landmark ? `
          <div>
            <label class="block text-sm font-medium text-gray-700">Landmark</label>
            <p class="text-gray-900">${booking.landmark}</p>
          </div>
          ` : ''}
          
          <div class="border-t pt-4 mt-4">
            <h4 class="text-lg font-medium text-gray-900 mb-3">Price Breakdown</h4>
            <div class="bg-gray-50 p-3 rounded">
              <div class="flex justify-between mb-2">
                <span>Base Service</span>
                <span>₱1,000</span>
              </div>
              ${hours > 2 ? `
              <div class="flex justify-between mb-2">
                <span>Duration (${hours}h)</span>
                <span>₱500</span>
              </div>
              ` : ''}
              <div class="flex justify-between font-bold text-lg border-t pt-2">
                <span>Total Amount:</span>
                <span>${formatCurrency(totalCost)}</span>
              </div>
            </div>
          </div>
        </div>
      `;
      
      const bookingDetailsElement = document.getElementById('bookingDetails');
      if (bookingDetailsElement) {
        bookingDetailsElement.innerHTML = detailsHtml;
        console.log('Booking details HTML updated');
      } else {
        console.error('bookingDetails element not found');
      }
    }

    function rescheduleBooking(bookingId) {
      currentBookingId = bookingId;
      document.getElementById('rescheduleModal').classList.remove('hidden');
    }

    function cancelBooking(bookingId) {
      if (confirm('Are you sure you want to cancel this booking?')) {
        // Send cancel request
        fetch(`/booking/${bookingId}/cancel`, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
          }
        })
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            alert('Booking cancelled successfully');
            location.reload();
          } else {
            alert('Error cancelling booking');
          }
        })
        .catch(error => {
          console.error('Error:', error);
          alert('Error cancelling booking');
        });
      }
    }

    function closeViewModal() {
      document.getElementById('viewBookingModal').classList.add('hidden');
      currentBookingId = null;
    }

    function closeRescheduleModal() {
      document.getElementById('rescheduleModal').classList.add('hidden');
      document.getElementById('rescheduleForm').reset();
      currentBookingId = null;
    }

    function submitReschedule() {
      const newDate = document.getElementById('newDate').value;
      const newTime = document.getElementById('newTime').value;

      if (!newDate || !newTime) {
        alert('Please select both date and time');
        return;
      }

      // Send reschedule request
      fetch(`/booking/${currentBookingId}/reschedule`, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
          date: newDate,
          time: newTime
        })
      })
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          alert('Booking rescheduled successfully');
          closeRescheduleModal();
          location.reload();
        } else {
          alert('Error rescheduling booking');
        }
      })
      .catch(error => {
        console.error('Error:', error);
        alert('Error rescheduling booking');
      });
    }

    // Rebook functionality
    function rebookAppointment(bookingId) {
      currentBookingId = bookingId;
      document.getElementById('rebookModal').classList.remove('hidden');
    }

    function closeRebookModal() {
      document.getElementById('rebookModal').classList.add('hidden');
      document.getElementById('rebookForm').reset();
      currentBookingId = null;
    }

    function submitRebook() {
      const rebookDate = document.getElementById('rebookDate').value;
      const rebookTime = document.getElementById('rebookTime').value;

      if (!rebookDate || !rebookTime) {
        alert('Please select both date and time');
        return;
      }

      // Send rebook request
      fetch(`/booking/${currentBookingId}/rebook`, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
          date: rebookDate,
          time: rebookTime
        })
      })
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          alert('Appointment rebooked successfully');
          closeRebookModal();
          location.reload();
        } else {
          alert('Error rebooking appointment: ' + (data.message || 'Unknown error'));
        }
      })
      .catch(error => {
        console.error('Error:', error);
        alert('Error rebooking appointment');
      });
    }

    // Review functionality
    function writeReview(bookingId) {
      currentBookingId = bookingId;
      document.getElementById('reviewModal').classList.remove('hidden');
      initializeStarRating();
    }

    function closeReviewModal() {
      document.getElementById('reviewModal').classList.add('hidden');
      document.getElementById('reviewForm').reset();
      document.getElementById('rating').value = '0';
      resetStarRating();
      currentBookingId = null;
    }

    function initializeStarRating() {
      const stars = document.querySelectorAll('.star');
      stars.forEach(star => {
        star.addEventListener('click', function() {
          const rating = this.getAttribute('data-rating');
          document.getElementById('rating').value = rating;
          updateStarDisplay(rating);
        });

        star.addEventListener('mouseover', function() {
          const rating = this.getAttribute('data-rating');
          updateStarDisplay(rating);
        });
      });

      document.querySelector('.star-rating').addEventListener('mouseleave', function() {
        const currentRating = document.getElementById('rating').value;
        updateStarDisplay(currentRating);
      });
    }

    function updateStarDisplay(rating) {
      const stars = document.querySelectorAll('.star');
      stars.forEach((star, index) => {
        if (index < rating) {
          star.classList.remove('text-gray-300');
          star.classList.add('text-yellow-400');
        } else {
          star.classList.remove('text-yellow-400');
          star.classList.add('text-gray-300');
        }
      });
    }

    function resetStarRating() {
      const stars = document.querySelectorAll('.star');
      stars.forEach(star => {
        star.classList.remove('text-yellow-400');
        star.classList.add('text-gray-300');
      });
    }

    function submitReview() {
      const rating = document.getElementById('rating').value;
      const reviewText = document.getElementById('reviewText').value;

      if (rating === '0') {
        alert('Please select a rating');
        return;
      }

      if (!reviewText.trim()) {
        alert('Please write a review');
        return;
      }

      // Send review request
      fetch(`/booking/${currentBookingId}/review`, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
          rating: rating,
          review: reviewText.trim()
        })
      })
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          alert('Review submitted successfully');
          closeReviewModal();
          location.reload();
        } else {
          alert('Error submitting review: ' + (data.message || 'Unknown error'));
        }
      })
      .catch(error => {
        console.error('Error:', error);
        alert('Error submitting review');
      });
    }

    // profile.js
    document.addEventListener('DOMContentLoaded', function() {
      // Booking Tab Navigation
      const bookingTabs = document.querySelectorAll('.booking-tab');
      const bookingContents = document.querySelectorAll('.booking-content');

      bookingTabs.forEach(tab => {
        tab.addEventListener('click', function() {
          const status = this.getAttribute('data-status');
          
          // Remove active class from all tabs
          bookingTabs.forEach(t => {
            t.classList.remove('active');
            t.classList.remove('border-yellow-500', 'text-yellow-600', 'border-blue-500', 'text-blue-600', 'border-red-500', 'text-red-600', 'border-green-500', 'text-green-600');
            t.classList.add('border-transparent', 'text-gray-500');
          });
          
          // Hide all content sections
          bookingContents.forEach(content => {
            content.classList.remove('active');
            content.classList.add('hidden');
          });
          
          // Add active class to clicked tab with appropriate colors
          this.classList.add('active');
          this.classList.remove('border-transparent', 'text-gray-500');
          
          if (status === 'pending') {
            this.classList.add('border-yellow-500', 'text-yellow-600');
          } else if (status === 'confirmed') {
            this.classList.add('border-blue-500', 'text-blue-600');
          } else if (status === 'cancelled') {
            this.classList.add('border-red-500', 'text-red-600');
          } else if (status === 'completed') {
            this.classList.add('border-green-500', 'text-green-600');
          }
          
          // Show corresponding content
          const targetContent = document.getElementById(status + '-content');
          if (targetContent) {
            targetContent.classList.remove('hidden');
            targetContent.classList.add('active');
          }
        });
      });

      // Dropdown logic
      const settingsButton = document.getElementById('settings-button');
      const settingsDropdown = document.getElementById('settings-dropdown');
      const notificationsButton = document.getElementById('notifications-button');
      const notificationsDropdown = document.getElementById('notifications-dropdown');

      // Settings dropdown
      settingsButton.addEventListener('click', function(e) {
        e.stopPropagation();
        settingsDropdown.classList.toggle('hidden');
        notificationsDropdown.classList.add('hidden'); // Close notifications when opening settings
      });

      // Notifications dropdown
      notificationsButton.addEventListener('click', function(e) {
        e.stopPropagation();
        notificationsDropdown.classList.toggle('hidden');
        settingsDropdown.classList.add('hidden'); // Close settings when opening notifications
      });

      // Close dropdowns when clicking outside
      window.addEventListener('click', function(e) {
        if (!settingsButton.contains(e.target) && !settingsDropdown.contains(e.target)) {
          settingsDropdown.classList.add('hidden');
        }
        if (!notificationsButton.contains(e.target) && !notificationsDropdown.contains(e.target)) {
          notificationsDropdown.classList.add('hidden');
        }
      });

      // Profile image change logic
      const profileImageInput = document.getElementById('profile-image-input');
      const profileImage = document.getElementById('profile-image');
      const profileUserIcon = document.getElementById('profile-usericon');

      profileImageInput.addEventListener('change', function(event) {
        const file = event.target.files[0];
        if (file) {
          const reader = new FileReader();
          reader.onload = function(e) {
            profileImage.src = e.target.result;
            profileImage.style.display = 'block';
            profileUserIcon.style.display = 'none';
          };
          reader.readAsDataURL(file);
        }
      });
    });

    // Notification functions
    function viewNotification(notificationId) {
      console.log('Viewing notification:', notificationId);
      // You can add more detailed notification view logic here
      // For now, we'll just close the dropdown
      document.getElementById('notifications-dropdown').classList.add('hidden');
    }

    function markAllAsRead() {
      // Hide notification badge
      const badge = document.getElementById('notification-badge');
      if (badge) {
        badge.style.display = 'none';
      }
      
      // Close dropdown
      document.getElementById('notifications-dropdown').classList.add('hidden');
      
      // You can add AJAX call here to mark notifications as read in backend
      console.log('All notifications marked as read');
    }
  </script>
</body>

</html>
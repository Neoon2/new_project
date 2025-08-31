<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta content="width=device-width, initial-scale=1" name="viewport" />
  <title>Profile</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet" />
  <link rel="icon" type="image/png" href="{{ asset('images/icon-logo/icon-j4win.png') }}">
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,400..700;1,400..700&display=swap');
  </style>
  <style>
    /* profile.css */
    body {
      font-family: 'Lora', sans-serif;
    }

    .font-lora {
      font-family: 'Arial', cursive;
    }

    /* Hide the default file input */
    input[type="file"] {
      display: none;
    }
  </style>
</head>

<body class="bg-[#f5f9fc] min-h-screen text-gray-900">
  <header class="flex items-center justify-between px-6 py-3 border-b border-gray-200 bg-grey relative">
    <div class="flex items-center space-x-3">
      <!-- Group logo: true size, not rounded, not shadowed -->
      <a href="user-homepage"><img src="{{ asset('images/icon-logo/j4winn.png') }} " alt="J4WIN MASSAGE" class="logo-img h-12 w-auto object-contain" style="border-radius:0; box-shadow:none;" /></a>
    </div>
    <div class="flex items-center space-x-6 text-gray-500 text-lg relative">
      <button aria-label="Notifications" class="hover:text-gray-700">
        <i class="far fa-bell"></i>
      </button>
      <div class="relative" id="settings-dropdown-container">
        <button aria-label="Settings" class="hover:text-gray-700 focus:outline-none" id="settings-button" type="button">
          <i class="fas fa-cog"></i>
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
  <main class="max-w-7xl mx-auto px-6 py-6">
    <section class="flex flex-col md:flex-row items-center md:items-start bg-white rounded-lg shadow-sm p-6 space-y-6 md:space-y-0 md:space-x-6">
      <div class="flex items-center space-x-4 flex-shrink-0 relative">
        <div class="w-20 h-20 rounded-full bg-gray-100 flex items-center justify-center shadow-md border border-gray-300">
          <img src="{{ asset($user->image) }}" alt="profile" class="w-20 h-20 rounded-full object-cover">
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
        <div class="flex items-center space-x-3 bg-blue-100 rounded-lg px-5 py-4 min-w-[140px] justify-center">
          <div class="text-blue-600 text-xl"><i class="far fa-calendar-alt"></i></div>
          <div class="text-center">
            <p class="text-xs text-blue-700 select-text">Total Bookings</p>
            <p class="font-semibold text-blue-700 text-lg select-text">{{ $Total_Bookings }}</p>
          </div>
        </div>
        <div class="flex items-center space-x-3 bg-green-100 rounded-lg px-5 py-4 min-w-[140px] justify-center">
          <div class="text-green-600 text-xl"><i class="far fa-clock"></i></div>
          <div class="text-center">
            <p class="text-xs text-green-700 select-text">Completed</p>
            <p class="font-semibold text-green-700 text-lg select-text">{{ $Completed }}</p>
          </div>
        </div>
        <div class="flex items-center space-x-3 bg-yellow-100 rounded-lg px-5 py-4 min-w-[140px] justify-center">
          <div class="text-yellow-600 text-xl"><i class="far fa-user"></i></div>
          <div class="text-center">
            <p class="text-xs text-yellow-700 select-text">Pending</p>
            <p class="font-semibold text-yellow-700 text-lg select-text">{{ $Pending }}</p>
          </div>
        </div>
      </div>
    </section>
    <section class="mt-8 bg-white rounded-lg shadow-sm p-6 min-h-[180px] flex flex-col">
      <h3 class="text-xs font-semibold text-gray-900 border-b border-orange-400 pb-1 select-text">Booking History</h3>
      <div class="flex-grow flex items-center justify-center text-xs font-semibold text-gray-900 select-text">
        @if ($Booking_History->isEmpty())
        <p class="text-gray-500">No Booking History</p>
        @else
        <div>
          @foreach ($Booking_History as $booking)
          <div>
            <div class="flex flex-col md:flex-row md:items-center md:justify-between bg-gray-50 rounded-lg shadow-sm p-4 mb-4 border border-gray-200">
              <div class="flex flex-col md:flex-row md:items-center md:space-x-6 flex-1">
                <div class="flex items-center space-x-3 mb-2 md:mb-0">
                  <div class="bg-blue-100 rounded-full p-2">
                    <i class="fas fa-user text-blue-600"></i>
                  </div>
                  <span class="font-semibold text-gray-900">{{ $booking->name }}</span>
                </div>
                <div class="flex flex-wrap md:flex-nowrap md:space-x-6 text-gray-800 text-sm w-full">
                  <span class="flex items-center mr-4 mb-2 md:mb-0 min-w-[120px]"><i class="far fa-calendar-alt mr-2"></i>{{ \Carbon\Carbon::parse($booking->date)->format('d M Y') }}</span>
                  <span class="flex items-center mr-4 mb-2 md:mb-0 min-w-[100px]"><i class="far fa-clock mr-2"></i>{{ \Carbon\Carbon::parse($booking->time)->format('g:i A') }}</span>
                  <span class="flex items-center mr-4 mb-2 md:mb-0 min-w-[130px]"><i class="fas fa-phone mr-2"></i>{{ $booking->contact_number }}</span>
                  <span class="flex items-center mr-4 mb-2 md:mb-0 min-w-[180px]">
                    <i class="fas fa-map-marker-alt mr-2"></i>
                    {{ $booking->type == 'home' ? $booking->home_address : $booking->hotel_address }}
                  </span>
                  <span class="flex items-center mr-4 mb-2 md:mb-0 min-w-[80px]"><i class="fas fa-users mr-2"></i>{{ $booking->pax }} pax</span>
                  <span class="flex items-center mr-4 mb-2 md:mb-0 min-w-[80px]"><i class="fas fa-hourglass-half mr-2"></i>{{ $booking->hours }} hrs</span>
                  <span class="flex items-center mr-4 mb-2 md:mb-0 min-w-[120px]"><i class="fas fa-building mr-2"></i>{{ $booking->branch }}</span>
                  <span class="flex items-center min-w-[140px]"><i class="fas fa-user-md mr-2"></i>{{ $booking->therapist }}</span>
                </div>
              </div>
            </div>
          </div>
          @endforeach
        </div>
        @endif
      </div>
    </section>
  </main>
  <script>
    // profile.js
    document.addEventListener('DOMContentLoaded', function() {
      // Dropdown logic
      const settingsButton = document.getElementById('settings-button');
      const settingsDropdown = document.getElementById('settings-dropdown');

      settingsButton.addEventListener('click', function(e) {
        e.stopPropagation();
        settingsDropdown.classList.toggle('hidden');
      });

      window.addEventListener('click', function(e) {
        if (!settingsButton.contains(e.target) && !settingsDropdown.contains(e.target)) {
          settingsDropdown.classList.add('hidden');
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
  </script>
</body>

</html>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta content="width=device-width, initial-scale=1" name="viewport" />
  <title>Profile</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&family=Pacifico&display=swap" rel="stylesheet" />
  <link rel="icon" type="image/png" href="{{ asset('images/icon-logo/icon-j4win.png') }}">
  <style>
    body {
      font-family: 'Arial', sans-serif;
      background: #f7f9fa;
    }

    .font-times {
      font-family: 'Times New Roman', cursive;
    }

    .edit-card {
      transition: box-shadow 0.2s;
    }

    .edit-card:hover {
      box-shadow: 0 8px 32px rgba(60, 60, 90, 0.10);
    }

    .edit-row:hover {
      background: #f3f4f6d0;
    }

    .edit-action {
      transition: color 0.2s;
    }

    .edit-action:hover {
      color: #363535;
    }

    .profile-pic-container:hover .profile-pic-overlay {
      opacity: 1;
    }

    .profile-pic-overlay {
      transition: opacity 0.2s;
    }

    .verify-link {
      color: #f97316;
      cursor: pointer;
    }

    .verify-link:hover {
      text-decoration: underline;
    }

    .modal-bg {
      background: rgba(0, 0, 0, 0.3);
    }

    .modal {
      background: #fff;
      border-radius: 1rem;
      max-width: 400px;
      width: 100%;
    }
  </style>
</head>

<body class="bg-[#f3f4f6d0] min-h-screen text-gray-900">
  <!-- Header -->
  <header class="flex items-center justify-between px-6 py-3 border-b border-gray-200 bg-white relative">
    <div class="flex items-center space-x-3">
      <!-- Group logo: true size, not rounded, not shadowed -->
      <a href="user-homepage"><img src="{{ asset('images/icon-logo/j4winn.png') }}" alt="J4WIN MASSAGE" class="logo-img h-10 w-auto object-contain" style="border-radius:0; box-shadow:none;" /></a>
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
          <a class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 cursor-pointer select-none" href="homepage" role="menuitem" tabindex="-1" id="settings-logout">Logout</a>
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
  <!-- Main Content -->
  <main class="w-full max-w-5xl mx-auto px-4 py-8">
    <h2 class="text-2xl font-bold mb-6 text-[#363535] tracking-tight">Edit Profile</h2>
    <!-- Profile Image Upload -->
    <div class="bg-white rounded-xl shadow edit-card mb-6 flex flex-col items-center py-8 relative">
      <div class="relative profile-pic-container">
        <!-- User icon as default profile image -->
        <div id="user-icon" class="w-24 h-24 rounded-full bg-gray-100 flex items-center justify-center border-4 border-white shadow-lg text-gray-400 text-6xl overflow-hidden relative">
          <img id="profile-img" src="{{ asset($user->image) }}" alt="Profile" class="w-24 h-24 rounded-full object-cover absolute inset-0" style="display:none;" />
          <!-- Pen icon moved inside the profile circle and brought to front -->
          <img src="{{ asset($user->image) }}" alt="profile-testing">
          <form method="POST" id="imageForm" action="{{ route('edit-profile.store') }}" enctype="multipart/form-data">
            @csrf
            <label for="profile-upload" class="absolute inset-0 w-24 h-24 rounded-full bg-black bg-opacity-35 flex items-center justify-center z-5 cursor-pointer">
              <i class="fas fa-pen text-white text-xl"></i>
              <input name="image" id="profile-upload" type="file" accept="image/*" class="hidden" />
            </label>
          </form>
          <script>
            document.getElementById('profile-upload').addEventListener('change', function() {
              if (this.files.length > 0) {
                document.getElementById('imageForm').submit();
              }
            });
          </script>
        </div>
      </div>
      <div class="mt-3 text-gray-700 font-semibold text-lg">{{ ucfirst($user->first_name) }} {{ ucfirst($user->last_name) }}</div>
    </div>
    </div>
    <!-- Editable Fields -->
    <div class="bg-white rounded-xl shadow edit-card divide-y divide-gray-200 mb-8">
      <!-- Name -->
      <div class="flex items-center justify-between px-6 py-4 edit-row">
        <div class="flex items-center space-x-2">
          <i class="fas fa-user text-[#363535] text-lg"></i>
          <span class="font-medium">Name</span>
        </div>
        <form method="POST" id="nameForm" action="{{ route('edit-name.store') }}">
          @csrf
          <input
            name="name"
            id="nameInput"
            value="{{ ucfirst($user->first_name) }} {{ ucfirst($user->last_name) }}"
            style="all: unset; text-align: right;" />
        </form>

        <script>
          document.getElementById('nameInput').addEventListener('blur', function() {
            const value = this.value.trim();
            if (value !== "") {
              document.getElementById('nameForm').submit();
            }
          });
        </script>
      </div>
      <!-- Gender -->
      <div class="flex items-center justify-between px-6 py-4 edit-row">
        <div class="flex items-center space-x-2">
          <i class="fas fa-venus-mars text-[#363535] text-lg"></i>
          <span class="font-medium">Gender</span>
        </div>
        <form method="POST" id="genderForm" action="{{ route('edit-gender.store') }}">
          @csrf
          <select name="gender" id="edit-gender" class="bg-transparent border-none text-right font-semibold text-gray-900 focus:outline-none">
            <option value="Male" {{ $user->gender === 'Male' ? 'selected' : '' }}>Male</option>
            <option value="Female" {{ $user->gender === 'Female' ? 'selected' : '' }}>Female</option>
            <option value="Other" {{ $user->gender === 'Other' ? 'selected' : '' }}>Other</option>
          </select>
        </form>

        <script>
          document.getElementById('edit-gender').addEventListener('change', function() {
            document.getElementById('genderForm').submit();
          });
        </script>
      </div>
      <!-- Phone -->
      <div class="flex items-center justify-between px-6 py-4 edit-row">
        <div class="flex items-center space-x-2">
          <i class="fas fa-phone-alt text-[#363535] text-lg"></i>
          <span class="font-medium">Phone</span>
        </div>
        <form method="POST" id="phoneForm" action="{{ route('edit-phone.store') }}">
          @csrf
          <input
            name="phone"
            id="edit-phone"
            type="text"
            class="bg-transparent border-none text-right font-semibold text-gray-900 focus:outline-none"
            value="{{ $user->phone }}"
            placeholder="Enter your phone number" />
        </form>

        <script>
          document.getElementById('edit-phone').addEventListener('blur', function() {
            const value = this.value.trim();
            if (value !== "") {
              document.getElementById('phoneForm').submit();
            }
          });
        </script>
      </div>
      <!-- Email -->
      <div class="flex items-center justify-between px-6 py-4 edit-row">
        <div class="flex items-center space-x-2">
          <i class="fas fa-envelope text-[#363535] text-lg"></i>
          <span class="font-medium">Email</span>
        </div>
        <div class="flex items-center space-x-2">
          <form method="POST" id="emailForm" action="{{ route('edit-email.store') }}">
            @csrf
            <input
              name="email"
              id="edit-email"
              type="email"
              class="bg-transparent border-none text-right font-semibold text-gray-900 focus:outline-none"
              value="{{ $user->email }}" />
            <span id="verify-email" class="verify-link text-xs font-semibold">
              {{ $user->email_verified_at ? 'Verified' : 'Verify Now' }}
            </span>
          </form>

          <script>
            document.getElementById('edit-email').addEventListener('blur', function() {
              const value = this.value.trim();
              if (value !== "") {
                document.getElementById('emailForm').submit();
              }
            });
          </script>
        </div>
      </div>
    </div>
    <!-- Change Password -->
    <h2 class="text-xl font-bold mb-4 text-[#363535]">Change Password</h2>
    <form method="POST" action="{{ route('update-password') }}" class="bg-white rounded-xl shadow edit-card divide-y divide-gray-200 mb-8">
      @csrf
      @method('PUT')
      <div class="px-6 py-4">
        <label class="block mb-1 text-[#475569] text-[13px]" for="current-password">Current Password</label>
        <div class="relative">
          <input name="current_password" class="w-full border border-gray-300 rounded-md px-3 py-2 pr-10 text-[13px] text-black focus:outline-none focus:ring-2 focus:ring-[#2563EB]" id="current-password" type="password" />
          <button type="button" class="absolute inset-y-0 right-0 pr-3 flex items-center" onclick="togglePassword('current-password')">
            <i class="fas fa-eye text-gray-400 hover:text-gray-600" id="current-password-icon"></i>
          </button>
        </div>
      </div>
      <div class="px-6 py-4">
        <label class="block mb-1 text-[#475569] text-[13px]" for="new-password">New Password</label>
        <div class="relative">
          <input name="password" class="w-full border border-gray-300 rounded-md px-3 py-2 pr-10 text-[13px] text-black focus:outline-none focus:ring-2 focus:ring-[#2563EB]" id="new-password" type="password" />
          <button type="button" class="absolute inset-y-0 right-0 pr-3 flex items-center" onclick="togglePassword('new-password')">
            <i class="fas fa-eye text-gray-400 hover:text-gray-600" id="new-password-icon"></i>
          </button>
        </div>
      </div>
      <div class="px-6 py-4">
        <label class="block mb-1 text-[#475569] text-[13px]" for="confirm-password">Confirm Password</label>
        <div class="relative">
          <input name="password_confirmation" class="w-full border border-gray-300 rounded-md px-3 py-2 pr-10 text-[13px] text-black focus:outline-none focus:ring-2 focus:ring-[#2563EB]" id="confirm-password" type="password" />
          <button type="button" class="absolute inset-y-0 right-0 pr-3 flex items-center" onclick="togglePassword('confirm-password')">
            <i class="fas fa-eye text-gray-400 hover:text-gray-600" id="confirm-password-icon"></i>
          </button>
        </div>
      </div>
      <div class="px-6 py-4">
        <button class="w-full bg-[#16C47F] text-white text-[13px] font-semibold rounded-md py-2 hover:bg-[#FFD65A] transition" type="submit">
          Change Password
        </button>
      </div>
    </form>
  </main>
  </div>
  <script src="{{ asset('js/profile.js') }}"></script>
  <script>
    // Email verify (demo)
    document.getElementById('verify-email').addEventListener('click', function() {
      alert('Verification link sent to your email (demo only)');
    });

    // Password toggle functionality
    function togglePassword(fieldId) {
      const passwordField = document.getElementById(fieldId);
      const toggleIcon = document.getElementById(fieldId + '-icon');
      
      if (passwordField.type === 'password') {
        passwordField.type = 'text';
        toggleIcon.classList.remove('fa-eye');
        toggleIcon.classList.add('fa-eye-slash');
      } else {
        passwordField.type = 'password';
        toggleIcon.classList.remove('fa-eye-slash');
        toggleIcon.classList.add('fa-eye');
      }
    }
  </script>
</body>

</html>
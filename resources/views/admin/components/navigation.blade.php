@props(['activeRoute' => ''])

<aside class="w-64 bg-white shadow flex flex-col py-6 px-4">
    <div class="mb-8">
        <img src="{{ asset('images/icon-logo/Group-Logo.png') }}" alt="Logo" class="h-12 mx-auto">
    </div>
    <nav class="flex-1">
        <ul class="space-y-2">
            <li>
                <a href="{{ route('admin.dashboard') }}" 
                   class="sidebar-link flex items-center px-4 py-2 rounded {{ $activeRoute === 'admin.dashboard' ? 'active' : '' }}">
                    <i class="fa-solid fa-chart-column mr-2"></i>Dashboards
                </a>
            </li>
            <li>
                <a href="{{ route('admin.appointment') }}" 
                   class="sidebar-link flex items-center px-4 py-2 rounded {{ $activeRoute === 'admin.appointment' ? 'active' : '' }}">
                    <i class="fa-solid fa-calendar-check mr-2"></i>Appointments
                </a>
            </li>
            <li>
                <a href="{{ route('admin.services') }}" 
                   class="sidebar-link flex items-center px-4 py-2 rounded {{ $activeRoute === 'admin.services' ? 'active' : '' }}">
                    <i class="fa-solid fa-bell-concierge mr-2"></i>Services
                </a>
            </li>
            <li>
                <a href="{{ route('admin.therapist') }}" 
                   class="sidebar-link flex items-center px-4 py-2 rounded {{ $activeRoute === 'admin.therapist' ? 'active' : '' }}">
                    <i class="fa-solid fa-user-md mr-2"></i>Therapists
                </a>
            </li>
            <li>
                <a href="{{ route('admin.users.index') }}" 
                   class="sidebar-link flex items-center px-4 py-2 rounded {{ str_starts_with($activeRoute, 'admin.users') ? 'active' : '' }}">
                    <i class="fa-solid fa-users mr-2"></i>User Management
                </a>
            </li>
            <li>
                <a href="{{ route('admin.reports') }}" 
                   class="sidebar-link flex items-center px-4 py-2 rounded {{ $activeRoute === 'admin.reports' ? 'active' : '' }}">
                    <i class="fa-solid fa-chart-line mr-2"></i>Reports
                </a>
            </li>
            <li>
                <a href="{{ route('admin.activitylogs') }}" 
                   class="sidebar-link flex items-center px-4 py-2 rounded {{ $activeRoute === 'admin.activitylogs' ? 'active' : '' }}">
                    <i class="fa-solid fa-clock-rotate-left mr-2"></i>Activity Logs
                </a>
            </li>
            <li>
                <a href="{{ route('admin.chatbot') }}" 
                   class="sidebar-link flex items-center px-4 py-2 rounded {{ $activeRoute === 'admin.chatbot' ? 'active' : '' }}">
                    <i class="fa-solid fa-comments mr-2"></i>Chatbot
                </a>
            </li>
            <li>
                <form method="POST" action="{{ route('admin.logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="sidebar-link flex items-center px-4 py-2 rounded w-full text-left">
                        <i class="fas fa-sign-out-alt mr-2"></i>Logout
                    </button>
                </form>
            </li>
        </ul>
    </nav>
</aside>
